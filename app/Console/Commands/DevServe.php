<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DevServe extends Command
{
    protected $signature = 'dev:serve';

    protected $description = 'Start the dev server, auto-detecting the LAN IP so mobile devices on any network can connect.';

    public function handle(): int
    {
        $ip = $this->detectLanIp();

        if (! $ip) {
            $this->warn('Could not detect a LAN IP — falling back to 127.0.0.1.');
            $ip = '127.0.0.1';
        }

        $this->info("Detected LAN IP: {$ip}");
        $this->info("Mobile devices → http://{$ip}:8000");
        $this->newLine();

        // Patch APP_URL and SERVER_HOST in .env so named routes, redirects,
        // and asset URLs all point to the correct LAN address automatically.
        $this->patchEnv('APP_URL', "http://{$ip}:8000");
        $this->patchEnv('SERVER_HOST', '0.0.0.0');

        // Expose the IP for vite.config.js so it sets the right origin.
        putenv("VITE_APP_HOST={$ip}");
        $_ENV['VITE_APP_HOST'] = $ip;

        // Clear config cache so Laravel picks up the updated APP_URL.
        $this->call('config:clear');

        // Hand off to the built-in `dev` command (serve + queue + vite).
        return $this->call('dev');
    }

    /**
     * Find the best non-loopback IPv4 address on this machine.
     *
     * Strategy 1: open a UDP socket toward 8.8.8.8 — the OS chooses the
     * correct outbound interface without actually sending a packet.
     * Strategy 2: parse ipconfig (Windows) / ip addr (Linux/Mac) output.
     */
    private function detectLanIp(): ?string
    {
        try {
            $socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
            socket_connect($socket, '8.8.8.8', 53);
            socket_getsockname($socket, $addr);
            socket_close($socket);

            if (isset($addr) && $addr !== '0.0.0.0' && $addr !== '127.0.0.1') {
                return $addr;
            }
        } catch (\Throwable) {
            // socket extension unavailable — fall through to ipconfig
        }

        $candidates = [];

        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('ipconfig') ?? '';
            preg_match_all('/IPv4 Address[.\s]+:\s*([\d.]+)/i', $output, $matches);
            $candidates = $matches[1] ?? [];
        } else {
            $output = shell_exec('ip -4 addr show') ?? '';
            preg_match_all('/inet ([\d.]+)/', $output, $matches);
            $candidates = $matches[1] ?? [];
        }

        foreach ($candidates as $candidate) {
            if ($this->isPrivateIp($candidate) && $candidate !== '127.0.0.1') {
                return $candidate;
            }
        }

        return null;
    }

    /** True for RFC-1918 private IPv4 addresses (192.168.x.x, 10.x.x.x, 172.16-31.x.x). */
    private function isPrivateIp(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }

        // FILTER_FLAG_NO_PRIV_RANGE blocks private ranges — so if the filter
        // *fails* here, the address IS private.
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    }

    /** Patch or add a KEY=VALUE line in the .env file. */
    private function patchEnv(string $key, string $value): void
    {
        $path = base_path('.env');

        if (! file_exists($path)) {
            return;
        }

        $contents = file_get_contents($path);

        if (preg_match("/^{$key}=.*/m", $contents)) {
            $contents = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $contents);
        } else {
            $contents .= "\n{$key}={$value}";
        }

        file_put_contents($path, $contents);
    }
}
