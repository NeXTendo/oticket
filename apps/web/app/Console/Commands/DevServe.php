<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DevServe extends Command
{
    protected $signature = 'dev:serve';

    protected $description = 'Start the main OTicket dev server on port 3000, auto-detecting the physical LAN IP.';

    public function handle(): int
    {
        chdir(base_path());

        $ip = $this->detectLanIp();

        if (! $ip) {
            $this->warn('Could not detect a LAN IP — falling back to 127.0.0.1.');
            $ip = '127.0.0.1';
        }

        if (file_exists(public_path('hot'))) {
            @unlink(public_path('hot'));
        }

        $this->info("Detected LAN IP: {$ip}");
        $this->info('Web & API (local) → http://127.0.0.1:3000');
        $this->info("Web & API (Wi-Fi) → http://{$ip}:3000");
        $this->newLine();

        $this->patchEnv('APP_URL', "http://{$ip}:3000");
        $this->patchEnv('SERVER_HOST', '0.0.0.0');

        $this->call('config:clear');

        return $this->call('dev');
    }

    /**
     * Find the best physical RFC-1918 LAN IPv4 address, ignoring VPN/virtual adapters.
     */
    private function detectLanIp(): ?string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('ipconfig') ?? '';
            $sections = preg_split('/\r?\n(?=\S)/', $output) ?: [];
            $preferred = [];
            $fallback = [];

            foreach ($sections as $section) {
                $header = strtok($section, "\r\n") ?: '';

                if (preg_match('/radmin|vpn|virtual|vmware|vbox|hyper-v|vethernet|wsl|bluetooth|tailscale|zerotier|hamachi|loopback/i', $header)) {
                    continue;
                }

                if (preg_match('/IPv4 Address[.\s]+:\s*([\d.]+)/i', $section, $match)) {
                    $candidate = $match[1];

                    if ($this->isPrivateIp($candidate) && $candidate !== '127.0.0.1') {
                        if (preg_match('/wi-fi|wireless|wlan/i', $header)) {
                            $preferred[] = $candidate;
                        } else {
                            $fallback[] = $candidate;
                        }
                    }
                }
            }

            if ($preferred !== []) {
                return $preferred[0];
            }

            if ($fallback !== []) {
                return $fallback[0];
            }
        } else {
            $output = shell_exec('ip -4 addr show') ?? '';
            preg_match_all('/inet ([\d.]+)/', $output, $matches);

            foreach ($matches[1] ?? [] as $candidate) {
                if ($this->isPrivateIp($candidate) && $candidate !== '127.0.0.1') {
                    return $candidate;
                }
            }
        }

        try {
            $socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
            socket_connect($socket, '8.8.8.8', 53);
            socket_getsockname($socket, $addr);
            socket_close($socket);

            if (isset($addr) && $this->isPrivateIp($addr) && $addr !== '127.0.0.1') {
                return $addr;
            }
        } catch (\Throwable) {
            // socket extension unavailable
        }

        return null;
    }

    /**
     * Determine whether the given IPv4 address belongs to an RFC-1918 private range.
     */
    private function isPrivateIp(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }

        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    }

    /**
     * Patch or add a KEY=VALUE line in the .env file.
     */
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
