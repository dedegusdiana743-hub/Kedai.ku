# Kedai.ku — push manual ke GitHub TANPA token tambahan.
# Default: TANPA konfirmasi (langsung push). Pakai -Confirm untuk KONFIR; Y/N.
# Tidak membaca/meminta/memuat GitHub token; auth diserahkan ke git credential.helper (manager/store/SSH).
# Remote: https://github.com/dedegusdiana743-hub/Kedai.ku (branch main).
param(
  [string]$Message = "chore: update Kedai.ku",
  [string]$Remote = "origin",
  [string]$Branch = "main",
  [switch]$Confirm
)

$ErrorActionPreference = 'Stop'

Write-Host ""
Write-Host "Kedai.ku -> $Remote/$Branch (tanpa token tambahan; pakai git credential helper/SSH yang sudah ada)"
Write-Host "File .env/.env.* (kecuali .env.example) TIDAK ikut commit (.gitignore)."
Write-Host ""

if ($Confirm) {
  $answer = Read-Host "KONFIR; Y/N"
  if ($answer -notmatch '^(y|Y|ya|YA|Ya|YES|yes)$') {
    Write-Host "Dibatalkan."
    exit 0
  }
}

git add -A

# Jangan commit .env/secret walau ada.
git reset -q -- .env .env.local 2>$null
git rm --cached -q .env 2>$null

# Commit hanya jika ada perubahan.
git diff --cached --quiet
if ($LASTEXITCODE -ne 0) {
  git commit -m $Message
} else {
  Write-Host "Tidak ada perubahan untuk di-commit."
}

git push $Remote $Branch
Write-Host "Selesai push ke $Remote/$Branch."
