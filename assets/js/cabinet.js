document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            loadOrders(this.dataset.filter);
        });
    });
    
    const searchInput = document.getElementById('search-input');
    const searchBtn = document.getElementById('search-btn');
    
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const query = searchInput.value.trim();
            if (query.length >= 2) {
                searchOrders(query);
            }
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query.length >= 2) {
                    searchOrders(query);
                }
            }
        });
    }
});

function loadOrders(filter) {
    const container = document.getElementById('orders-container');
    if (!container) return;
    
    container.innerHTML = '<p>Загрузка...</p>';
    
    fetch(`/myrma_pvz/api/orders.php?filter=${filter}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<p style="color: #FF870E;">${data.error}</p>`;
                return;
            }
            
            if (data.orders.length === 0) {
                container.innerHTML = '<p>Заказов не найдено</p>';
                return;
            }
            
            let html = '<table><thead><tr>';
            html += '<th>№ заказа</th><th>Клиент</th><th>Телефон</th>';
            html += '<th>Дата поступления</th><th>Статус</th><th>Габариты</th><th>Ячейка</th>';
            html += '</tr></thead><tbody>';
            
            data.orders.forEach(order => {
                html += `<tr>
                    <td>${order.order_number}</td>
                    <td>${order.client_name}</td>
                    <td>${order.client_phone}</td>
                    <td>${order.pickup_date}</td>
                    <td style="color: ${getStatusColor(order.status)};">${getStatusText(order.status)}</td>
                    <td>${getDimensionText(order.dimensions)}</td>
                    <td>${order.cell_number}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<p style="color: #FF870E;">Ошибка загрузки данных</p>';
        });
}

function searchOrders(query) {
    const container = document.getElementById('orders-container');
    if (!container) return;
    
    container.innerHTML = '<p>Поиск...</p>';
    
    fetch(`/myrma_pvz/api/orders.php?search=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<p style="color: #FF870E;">${data.error}</p>`;
                return;
            }
            
            if (data.orders.length === 0) {
                container.innerHTML = '<p>Заказы не найдены</p>';
                return;
            }
            
            let html = '<table><thead><tr>';
            html += '<th>№ заказа</th><th>Клиент</th><th>Телефон</th>';
            html += '<th>Дата поступления</th><th>Статус</th><th>Габариты</th><th>Ячейка</th>';
            html += '</tr></thead><tbody>';
            
            data.orders.forEach(order => {
                html += `<tr>
                    <td>${order.order_number}</td>
                    <td>${order.client_name}</td>
                    <td>${order.client_phone}</td>
                    <td>${order.pickup_date}</td>
                    <td style="color: ${getStatusColor(order.status)};">${getStatusText(order.status)}</td>
                    <td>${getDimensionText(order.dimensions)}</td>
                    <td>${order.cell_number}</td>
                </tr>`;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<p style="color: #FF870E;">Ошибка поиска</p>';
        });
}

function getStatusText(status) {
    const statuses = {'waiting': 'Ожидает выдачи', 'issued': 'Выдан', 'overdue': 'Просрочен'};
    return statuses[status] || status;
}

function getDimensionText(dimension) {
    const dimensions = {'small': 'Маленький', 'medium': 'Средний', 'large': 'Крупногабаритный'};
    return dimensions[dimension] || dimension;
}

function getStatusColor(status) {
    const colors = {'waiting': '#ECD198', 'issued': '#D6A53C', 'overdue': '#FF870E'};
    return colors[status] || '#CCB294';
}