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
Write-Host ''
Write-Host 'Buat Personal Access Token di: https://github.com/settings/tokens'
Write-Host 'Classic token  : centang scope "repo".'
Write-Host 'Fine-grained   : akses repo ini, Contents = Read and write.'
Write-Host 'Input di bawah tersembunyi dan token tidak disimpan ke file/commit.'
Write-Host ''
$secure = Read-Host -Prompt 'GitHub Personal Access Token' -AsSecureString
$bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secure)
try { $token = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($bstr) }
finally { [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr) }

if ([string]::IsNullOrWhiteSpace($token)) { throw 'Token kosong; push dibatalkan.' }

# Askpass sementara (token dibaca dari ENV, bukan ditulis ke file).
$askpass = Join-Path ([System.IO.Path]::GetTempPath()) ('git-askpass-' + [guid]::NewGuid().ToString('N') + '.cmd')
Set-Content -Path $askpass -Encoding ASCII -Value @'
@echo off
echo %1 | findstr /I "username" >nul
if errorlevel 1 (echo %GIT_TOKEN%) else (echo x-access-token)
'@

$env:GIT_ASKPASS = $askpass
$env:GIT_TERMINAL_PROMPT = '0'
$env:GCM_INTERACTIVE = 'Never'
$env:GIT_TOKEN = $token
$pushExit = 1

try {
    & $Git push -u origin main
    $pushExit = $LASTEXITCODE
}
finally {
    $env:GIT_TOKEN = $null
    $env:GIT_ASKPASS = $null
    Remove-Item $askpass -Force -ErrorAction SilentlyContinue
    Clear-Variable token -ErrorAction SilentlyContinue
}

if ($pushExit -ne 0) { throw "Push gagal (exit $pushExit). Periksa scope/expiry token." }
Write-Host ''
Write-Host 'Push berhasil. Cek: https://github.com/noviyantirj/Sistem-Peminjaman-Inventaris-Laboratorium-RT-RW-'
