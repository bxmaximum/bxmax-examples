BX.ready(function() {
    const purchasesList = document.getElementById('purchases-list');

    BX.PULL.subscribe({
        moduleId: 'vendor.recent-purchases',
        command: 'purchase.completed',
        callback: function(data) {
            if (data && data.name && data.url) {
                addNewPurchase(data);
            }
        }
    });

    function addNewPurchase(data) {
        const purchaseItem = document.createElement('div');
        purchaseItem.className = 'purchase-item new';
        purchaseItem.dataset.productId = data.id;

        purchaseItem.innerHTML = `
            <div class="purchase-item__content">
                <div class="purchase-item__text">
                    <a href="${data.url}" class="purchase-item__link">
                        ${BX.util.htmlspecialchars(data.name)}
                    </a>
                    <span class="purchase-item__time">
                        только что приобретён
                    </span>
                </div>
            </div>
        `;

        // Добавляем в начало списка
        if (purchasesList.firstChild) {
            purchasesList.insertBefore(purchaseItem, purchasesList.firstChild);
        } else {
            purchasesList.appendChild(purchaseItem);
        }

        // Убираем класс new через 3 секунды
        setTimeout(() => {
            purchaseItem.classList.remove('new');
        }, 3000);

        // Ограничиваем количество элементов
        const items = purchasesList.querySelectorAll('.purchase-item');
        if (items.length > 10) {
            items[items.length - 1].remove();
        }

        // Убираем сообщение о пустом списке
        const emptyMessage = purchasesList.querySelector('.recent-purchases__empty');
        if (emptyMessage) {
            emptyMessage.remove();
        }
    }
});