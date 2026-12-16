document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('low-stock-alert');
    if (!container) {
        return;
    }

    const apiUrl = container.dataset.apiUrl;
    const itemBaseUrl = container.dataset.itemBaseUrl;
    const button = document.getElementById('refresh-low-stock');
    const message = document.getElementById('low-stock-message');
    const table = container.querySelector('table');
    const tbody = table.querySelector('tbody');

    // 文字を入れたセル（td）を作る
    const createCell = (text, className = '') => {
        const td = document.createElement('td');
        td.textContent = text;
        if (className) {
            td.className = className;
        }
        return td;
    };

    // 受け取った商品から、表の行を作る
    const renderItems = (items) => {
        tbody.replaceChildren();

        if (items.length === 0) {
            table.hidden = true;
            message.textContent = '在庫アラートはありません';
            return;
        }

              items.forEach((item) => {
            const tr = document.createElement('tr');
            tr.appendChild(createCell(item.item_code));

            const nameCell = document.createElement('td');
            const link = document.createElement('a');
            link.href = `${itemBaseUrl}/${item.id}`;
            link.textContent = item.name;
            nameCell.appendChild(link);
            tr.appendChild(nameCell);

            tr.appendChild(createCell(item.category));
            tr.appendChild(createCell(item.stock, 'text-end text-danger fw-bold'));
            tr.appendChild(createCell(item.reorder_point, 'text-end'));

            const badgeCell = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'badge bg-danger';
            badge.textContent = '要発注';
            badgeCell.appendChild(badge);
            tr.appendChild(badgeCell);

            tbody.appendChild(tr);
        });

        message.textContent = '';
        table.hidden = false;
    };

    // APIから在庫アラートを取得する
    const loadLowStockItems = async () => {
        button.disabled = true;
        message.textContent = '読み込み中…';

        try {
            const response = await fetch(apiUrl, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const json = await response.json();
            renderItems(json.data);
        } catch (error) {
            console.error(error);
            tbody.replaceChildren();
            table.hidden = true;
            message.textContent = '在庫情報の取得に失敗しました';
        } finally {
            button.disabled = false;
        }
    };

    button.addEventListener('click', loadLowStockItems);
    loadLowStockItems();
});