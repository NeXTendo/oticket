<#
  Starts all three OTicket applications on clean LAN-accessible ports:
    - Web & API (apps/web)       -> :3000
    - Admin     (apps/admin)     -> :3001
    - Organizer (apps/organizer) -> :3002

  Usage:
    .\dev.ps1
#>

$ErrorActionPreference = "Stop"

$root = Split-Path -Parent $MyInvocation.MyCommand.Path
$concurrently = Join-Path $root "apps\web\node_modules\.bin\concurrently.cmd"

if (-not (Test-Path $concurrently)) {
    throw "concurrently was not found at $concurrently. Run 'npm install' inside apps/web first."
}

# Remove stale Vite HMR hot files so all apps serve compiled assets on ports 3000-3002
foreach ($app in @("web", "admin", "organizer")) {
    $hotFile = Join-Path $root "apps\$app\public\hot"
    if (Test-Path $hotFile) {
        Remove-Item $hotFile -Force -ErrorAction SilentlyContinue
    }
}

$lanIp = "127.0.0.1"
try {
    $ipconfig = ipconfig | Out-String
    $sections = $ipconfig -split "\r?\n(?=\S)"
    foreach ($section in $sections) {
        $header = ($section -split "\r?\n")[0]
        if ($header -match "radmin|vpn|virtual|vmware|vbox|hyper-v|vethernet|wsl|bluetooth|tailscale|zerotier|hamachi|loopback") {
            continue
        }
        if ($section -match "IPv4 Address[.\s]+:\s*(192\.168\.\d+\.\d+|10\.\d+\.\d+\.\d+|172\.(1[6-9]|2\d|3[0-1])\.\d+\.\d+)") {
            $lanIp = $Matches[1]
            if ($header -match "wi-fi|wireless|wlan") {
                break
            }
        }
    }
} catch {
    # Keep 127.0.0.1 fallback
}

Write-Host ""
Write-Host "OTicket 3-App Dev Stack" -ForegroundColor Cyan
Write-Host "  Web & API : http://127.0.0.1:3000  |  http://${lanIp}:3000" -ForegroundColor Green
Write-Host "  Admin     : http://127.0.0.1:3001  |  http://${lanIp}:3001" -ForegroundColor Yellow
Write-Host "  Organizer : http://127.0.0.1:3002  |  http://${lanIp}:3002" -ForegroundColor Magenta
Write-Host ""

& $concurrently `
    --names "web,admin,organizer" `
    --prefix-colors "green,yellow,magenta" `
    "php apps/web/artisan dev:serve" `
    "php apps/admin/artisan dev:serve" `
    "php apps/organizer/artisan dev:serve"
