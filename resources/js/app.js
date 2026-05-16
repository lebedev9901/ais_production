import './bootstrap';

function updateNotificationCounters() {
    const badges = document.querySelectorAll('[data-notifications-count]');

    if (!badges.length) {
        return;
    }

    fetch('/notifications/unread-count', {
        headers: {
            'Accept': 'application/json',
        },
    })
        .then(response => response.json())
        .then(data => {
            badges.forEach((badge) => {
                badge.textContent = data.count;

                if (data.count > 0) {
                    badge.classList.remove('is-hidden');
                } else {
                    badge.classList.add('is-hidden');
                }
            });
        })
        .catch(() => {
            // тихо игнорируем, чтобы интерфейс не ломался
        });
}

updateNotificationCounters();

setInterval(updateNotificationCounters, 5000);

import Sortable from 'sortablejs';

function showToast(message, type = 'success') {
    const toast = document.createElement('div');

    toast.className = `toast toast-${type}`;
    toast.textContent = message;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 2500);
}

function updateKanbanEmptyStates() {
    document.querySelectorAll('[data-kanban-column]').forEach((column) => {
        const cardsCount = column.querySelectorAll('[data-task-id]').length;
        const empty = column.querySelector('[data-kanban-empty]');

        if (!empty) {
            return;
        }

        if (cardsCount > 0) {
            empty.classList.add('is-hidden');
        } else {
            empty.classList.remove('is-hidden');
        }
    });
}

function updateKanbanCounters() {
    document.querySelectorAll('[data-kanban-column]').forEach((column) => {
        const cardsCount = column.querySelectorAll('[data-task-id]').length;

        const columnWrapper = column.closest('.kanban-column');
        const counter = columnWrapper?.querySelector('[data-kanban-count]');

        if (counter) {
            counter.textContent = cardsCount;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const columns = document.querySelectorAll('[data-kanban-column]');

    columns.forEach((column) => {
        new Sortable(column, {
            group: 'tasks',
            animation: 150,
            draggable: '[data-task-id]',

            onEnd: function (event) {
                const taskId = event.item.dataset.taskId;
                const newStatus = event.to.dataset.status;
                const oldColumn = event.from;
                const oldIndex = event.oldIndex;

                fetch(`/master/tasks/${taskId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content'),
                    },
                    body: JSON.stringify({
                        status: newStatus,
                    }),
                })
                    .then(async response => {
                        const data = await response.json();

                        if (!response.ok) {
                            oldColumn.insertBefore(
                                event.item,
                                oldColumn.children[oldIndex] || null
                            );

                            updateKanbanEmptyStates();
                            updateKanbanCounters();

                            showToast(data.message || 'Переход запрещён', 'error');
                            return;
                        }

                        showToast(data.message || 'Статус обновлён', 'success');
                        updateKanbanEmptyStates();
                        updateKanbanCounters();
                    })
                    .catch(() => {
                        oldColumn.insertBefore(
                            event.item,
                            oldColumn.children[oldIndex] || null
                        );

                        showToast('Ошибка соединения', 'error');
                         updateKanbanEmptyStates();
                         updateKanbanCounters();
                    });
            },
        });
    });

    updateKanbanEmptyStates();
    updateKanbanCounters();
});

