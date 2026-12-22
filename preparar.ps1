$ErrorActionPreference = 'Stop'
Write-Host 'Preparando Encuesta configurable...'
if (-not (Get-Command docker -ErrorAction SilentlyContinue)) { throw 'Docker Desktop no está instalado o no está en PATH.' }
docker compose up -d --build
Write-Host 'Servicios iniciados. Ejecuta docker compose ps y abre http://localhost:3000'
