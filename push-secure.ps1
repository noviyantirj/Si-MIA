#requires -Version 5.1
<#
  Push secara aman ke GitHub dengan Personal Access Token (PAT).
  - Token diminta via Read-Host -AsSecureString (TERSEMBUNYI).
  - Token TIDAK disimpan ke file/commit/log; di-clear di finally.
  - Tidak pernah force-push.

  Jalankan di PowerShell pada folder repo:
      .\push-secure.ps1
#>
$ErrorActionPreference = 'Stop'

$Git = 'C:\Program Files\Git\bin\git.exe'
if (-not (Test-Path $Git)) { $Git = (Get-Command git -ErrorAction Stop).Source }

Set-Location $PSScriptRoot

# Pastikan remote ada.
$remoteUrl = 'https://github.com/noviyantirj/Sistem-Peminjaman-Inventaris-Laboratorium-RT-RW-.git'
$existing = (& $Git remote get-url origin 2>$null)
if (-not $existing) { & $Git remote add origin $remoteUrl }
elseif ($existing -ne $remoteUrl) { & $Git remote set-url origin $remoteUrl }

# PAT via prompt aman.
$secure = Read-Host -Prompt 'GitHub Personal Access Token (scope: repo)' -AsSecureString
$bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
try { $token = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr) }
finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr) }

# Askpass sementara (token dibaca dari ENV, bukan ditulis ke file).
$askpass = Join-Path ([System.IO.Path]::GetTempPath()) ('git-askpass-' + [guid]::NewGuid().ToString('N') + '.ps1')
Set-Content -Path $askpass -Value @'
param([string]$Prompt = '')
if ($Prompt -match 'Username') { 'x-access-token' } else { $env:GIT_TOKEN }
'@

$env:GIT_ASKPASS = "powershell -NoProfile -File `"$askpass`""
$env:GIT_TERMINAL_PROMPT = '0'
$env:GCM_INTERACTIVE = 'Never'
$env:GIT_TOKEN = $token

try {
    & $Git push -u origin main
}
finally {
    $env:GIT_TOKEN = $null
    $env:GIT_ASKPASS = $null
    Remove-Item $askpass -Force -ErrorAction SilentlyContinue
    Clear-Variable token -ErrorAction SilentlyContinue
}
