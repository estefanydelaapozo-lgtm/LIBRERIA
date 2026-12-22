# Ejecutar en la carpeta del proyecto, con .env creado y Docker Desktop abierto
New-Item -ItemType Directory -Force evidencias | Out-Null
function Paso($nombre, [scriptblock]$cmd) {
  Write-Host "`n===== $nombre =====" -ForegroundColor Cyan
  & $cmd 2>&1 | Out-String -Width 160 | Tee-Object -FilePath "evidencias\$nombre.txt" | Write-Host
}
Paso "01-equipo" { "Usuario: $env:USERNAME  Equipo: $env:COMPUTERNAME"; Get-Date; docker --version; docker compose version }
Paso "02-up" { docker compose up -d --build --wait }
Paso "03-ps" { docker compose ps }
Paso "04-non-root" { foreach ($s in "app","worker") { "--- $s"; docker compose exec -T $s whoami; docker compose exec -T $s id } }
Paso "05-migraciones" { docker compose exec -T app php artisan migrate:status }
Paso "06-puertos" { foreach ($p in 5432,6379) { "Puerto $p abierto en el host: " + (Test-NetConnection localhost -Port $p -WarningAction SilentlyContinue).TcpTestSucceeded } }

$api = "http://localhost:8000/api"
function Entrar($correo) {
  $r = Invoke-RestMethod "$api/login" -Method Post -ContentType "application/json" -Body (@{email=$correo;password="password"} | ConvertTo-Json)
  @{ Authorization = "Bearer $($r.token)"; Accept = "application/json" }
}
Paso "07-e2e" {
  $c = Entrar "cliente@demo.com"; $b = Entrar "bodega@demo.com"
  $libro = (Invoke-RestMethod "$api/productos" -Headers $c) | Where-Object { $_.stock -gt 0 } | Select-Object -First 1
  $h = $c.Clone(); $h["Idempotency-Key"] = [guid]::NewGuid().ToString()
  $p = Invoke-RestMethod "$api/pedidos" -Method Post -Headers $h -ContentType "application/json" -Body "{`"items`":[{`"product_id`":$($libro.id),`"cantidad`":1}]}"
  "POST /pedidos -> pedido #$($p.id) $($p.status)"
  $h["Idempotency-Key"] = [guid]::NewGuid().ToString()
  $x = Invoke-RestMethod "$api/pedidos/$($p.id)/pago" -Method Post -Headers $h -ContentType "application/json" -Body '{"metodo":"tarjeta"}'
  "POST pago -> $($x.status)"
  $y = Invoke-RestMethod "$api/pedidos/$($p.id)/estado" -Method Put -Headers $b -ContentType "application/json" -Body '{"estado":"preparando"}'
  "PUT estado -> $($y.status)"
}
Start-Sleep 5
Paso "08-logs-worker" { docker compose logs worker --tail 20 }
Paso "09-stats" { docker compose stats --no-stream }
function Contar { "select count(*) from orders;" | docker compose exec -T db psql -U pedidos -d pedidos -tA }
Paso "10-persistencia" {
  "Pedidos antes: $(Contar)"
  docker compose down; docker compose up -d --wait
  "Pedidos despues: $(Contar)"
}
Paso "11-reinicio" {
  docker compose exec -T app sh -c "kill 1"; Start-Sleep 20
  "Reinicios de app: " + (docker inspect -f "{{.RestartCount}}" pedidos-app-1); docker compose ps
}
Paso "12-imagenes" { docker images --format "table {{.Repository}}\t{{.Tag}}\t{{.Size}}" | Select-String "REPOSITORY|pedidos" }
