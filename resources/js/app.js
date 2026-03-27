import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Notification functionality
document.addEventListener('DOMContentLoaded', function() {
    const notificationBtn = document.getElementById('notification-btn');
    const notificationDropdown = document.getElementById('notification-dropdown');
    const notificationBadge = document.getElementById('notification-badge');
    const notificationList = document.getElementById('notification-list');
    const markAllReadBtn = document.getElementById('mark-all-read');

    // Toggle notification dropdown
    if (notificationBtn) {
        notificationBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Notification button clicked');
            console.log('Dropdown element:', notificationDropdown);
            console.log('Dropdown classList:', notificationDropdown.classList);
            notificationDropdown.classList.toggle('hidden');
            console.log('Dropdown classList after toggle:', notificationDropdown.classList);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!notificationDropdown.contains(e.target) && !notificationBtn.contains(e.target)) {
                notificationDropdown.classList.add('hidden');
            }
        });
    }

    // Mark all as read
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            console.log('Mark all as read clicked');
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            console.log('CSRF Token:', csrfToken ? csrfToken.getAttribute('content') : 'NOT FOUND');
            
            fetch('/api/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : '',
                    'Content-Type': 'application/json'
                }
            }).then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
              .then(data => {
                  console.log('Response data:', data);
                  if (data.success) {
                      // Reload notifications
                      loadNotifications();
                  }
              })
              .catch(error => {
                  console.error('Error marking all as read:', error);
              });
        });
    }

    // Load notifications
    function loadNotifications() {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                updateNotificationBadge(data.unread_count);
                updateNotificationList(data.notifications);
            })
            .catch(error => console.error('Error loading notifications:', error));
    }

    // Update notification badge
    function updateNotificationBadge(count) {
        if (notificationBadge) {
            if (count > 0) {
                notificationBadge.textContent = count;
                notificationBadge.classList.remove('hidden');
            } else {
                notificationBadge.classList.add('hidden');
            }
        }
    }

    // Update notification list
    function updateNotificationList(notifications) {
        if (notificationList) {
            notificationList.innerHTML = '';
            
            if (notifications.length === 0) {
                notificationList.innerHTML = '<div class="p-4 text-center text-gray-500">Tidak ada notifikasi</div>';
                return;
            }

            notifications.forEach(notification => {
                const notificationItem = document.createElement('div');
                notificationItem.className = `p-3 border-b border-gray-200 hover:bg-gray-50 ${notification.is_read ? 'opacity-60' : ''}`;
                
                const icon = document.createElement('span');
                icon.className = 'text-lg mr-2';

                const content = document.createElement('div');
                content.className = 'flex-1';
                
                const title = document.createElement('div');
                title.className = 'font-medium text-gray-900';
                title.textContent = notification.title;
                
                const message = document.createElement('div');
                message.className = 'text-sm text-gray-600 mt-1';
                message.textContent = notification.message;
                
                const time = document.createElement('div');
                time.className = 'text-xs text-gray-400 mt-2';
                time.textContent = new Date(notification.created_at).toLocaleString('id-ID');
                
                content.appendChild(title);
                content.appendChild(message);
                content.appendChild(time);

                const actions = document.createElement('div');
                actions.className = 'flex space-x-2 mt-2';
                
                if (notification.action_url) {
                    const actionBtn = document.createElement('a');
                    actionBtn.href = notification.action_url;
                    actionBtn.className = 'text-sm text-blue-600 hover:text-blue-800';
                    actionBtn.textContent = 'Lihat';
                    actions.appendChild(actionBtn);
                }

                if (!notification.is_read) {
                    const readBtn = document.createElement('button');
                    readBtn.className = 'text-sm text-gray-600 hover:text-gray-800';
                    readBtn.textContent = 'Tandai Dibaca';
                    readBtn.addEventListener('click', function() {
                        markAsRead(notification.id);
                    });
                    actions.appendChild(readBtn);
                }

                notificationItem.appendChild(icon);
                notificationItem.appendChild(content);
                notificationItem.appendChild(actions);
                
                notificationList.appendChild(notificationItem);
            });
        }
    }

    // Mark notification as read
    function markAsRead(id) {
        console.log('Mark as read clicked for ID:', id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        console.log('CSRF Token:', csrfToken ? csrfToken.getAttribute('content') : 'NOT FOUND');
        
        fetch(`/api/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : '',
                'Content-Type': 'application/json'
            }
        }).then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
          .then(data => {
              console.log('Response data:', data);
              if (data.success) {
                  // Reload notifications
                  loadNotifications();
              }
          })
          .catch(error => {
              console.error('Error marking as read:', error);
          });
    }

    // Load notifications on page load
    loadNotifications();

    // Update notifications every 30 seconds
    setInterval(loadNotifications, 30000);
});