# Testing: Gerenciador de Calculos

## Overview
PHP + MySQL task manager for calculating storage fees (Armazenagem), insurance (ADV), and final invoiced value with ISS tax.

## Environment Setup

### MySQL
```bash
sudo systemctl start mysql
# If root auth fails:
sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY ''; FLUSH PRIVILEGES;"
mysql -u root -e "CREATE DATABASE IF NOT EXISTS form_agendamento;"
mysql -u root form_agendamento < database.sql
```

### PHP Server
```bash
nohup php -S 0.0.0.0:8000 > /tmp/php-server.log 2>&1 &
curl -s 'http://localhost:8000/api.php?action=listar' | python3 -m json.tool
```

## Browser Testing with Playwright CDP

Direct GUI typing in Chrome may lose focus (KRunner or other desktop elements steal it). Use Playwright via CDP for reliable form interactions:

```python
from playwright.sync_api import sync_playwright
p = sync_playwright().start()
browser = p.chromium.connect_over_cdp('http://localhost:29229')
page = browser.contexts[0].pages[0]
page.goto('http://localhost:8000')
```

Use `page.fill('#field_id', 'value')` and `page.click('#button_id')` for form interactions. Use the `computer` tool for screenshots.

### Chrome Stability
Chrome may crash with GPU-related errors. If CDP connection is refused, restart Chrome:
```bash
pkill -f chrome; sleep 3
DISPLAY=:0 /opt/.devin/chrome/chrome/linux-137.0.7118.2/chrome-linux64/chrome \
  --no-first-run --no-sandbox --remote-debugging-port=29229 \
  --disable-gpu --disable-software-rasterizer --disable-dev-shm-usage \
  --in-process-gpu http://localhost:8000 &
```
The exact Chrome path might change — use `which google-chrome` or check `/opt/.devin/chrome/` for the current version.

## Key Selectors
- Add button: `#btnAdicionar`
- Modal: `#modalOverlay`
- Form fields: `#descricao`, `#data_entrada`, `#data_saida`, `#pallets`, `#valor_nf`, `#valor_armazenagem_unitario`, `#taxa_adv`
- Save button: `#btnSalvar`
- Task cards: `.tarefa-card`
- Status badge: `.badge-status`
- Filter buttons: `[data-filtro="todos"]`, `[data-filtro="pendente"]`, `[data-filtro="concluido"]`
- Edit/Delete/Check buttons: `.btn-edit`, `.btn-delete`, `.btn-check`
- Empty state message: `.vazio`
- Detail labels/values: `.detalhe-label`, `.detalhe-valor`

## Calculation Verification
Use these known values to verify formulas:

**Input:** 12 days, 10 pallets, NF R$ 50,000, Armazenagem R$ 1.30/dia, Taxa ADV 0.0015
```
Armazenagem = dias × pallets × taxa_armazenagem = 12 × 10 × 1.30 = R$ 156,00
ADV = (NF / 28) × dias × taxa_adv = (50000/28) × 12 × 0.0015 = R$ 32,14
Resultado = Armazenagem + ADV = R$ 188,14
ISS = Resultado × 0.05 = R$ 9,41
Valor Final = Resultado + ISS = R$ 197,55
```

**After editing pallets to 20:**
```
Armazenagem = 12 × 20 × 1.30 = R$ 312,00
ADV = R$ 32,14 (unchanged)
ISS = (312 + 32.14) × 0.05 = R$ 17,21
Valor Final = R$ 361,35
```

## Test Checklist
1. Empty state: header, subtitle, empty message, filter buttons, + Nova Tarefa button
2. Add task: fill form, verify all calculated values match formulas exactly
3. Edit task: change pallets, verify recalculation
4. Toggle status: pendente → concluido, verify visual changes (green border, badge)
5. Filter: Pendentes shows 0 when all concluido, Concluidos shows task, Todos shows all
6. Delete task: confirm dialog, verify empty state returns

## API Endpoints
All via `api.php?action=<action>`:
- `listar` — GET all tasks with calculations
- `adicionar` — POST new task
- `editar` — POST update task
- `excluir` — POST delete task (requires `id`)
- `toggle_status` — POST toggle pendente/concluido

## Devin Secrets Needed
None — uses local MySQL with passwordless root access.
