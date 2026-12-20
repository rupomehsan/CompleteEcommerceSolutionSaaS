import { defineStore } from "pinia";

/**
 * App-wide state that doesn't belong to a single module.
 *
 * notifications: feed for the topbar bell. Push items from anywhere:
 *   global_store().push_notification({ title: "Backup finished", meta: "2 min ago", icon: "fa-solid fa-database", to: { name: "adminDashboard" } })
 */
let notificationId = 0;

export const global_store = defineStore("global_store", {
  state: () => ({
    notifications: [],
    // Kept for backwards compatibility with older header code.
    unseen_vouchers: [],
  }),

  getters: {
    unread_count: (state) => state.notifications.filter((n) => !n.read).length,
  },

  actions: {
    push_notification(notification) {
      this.notifications.unshift({
        id: notification.id ?? `n-${++notificationId}`,
        title: notification.title ?? "Notification",
        meta: notification.meta ?? "",
        icon: notification.icon ?? "fa-regular fa-bell",
        to: notification.to ?? null,
        read: Boolean(notification.read),
      });
    },

    mark_notification_read(id) {
      const item = this.notifications.find((n) => n.id === id);
      if (item) item.read = true;
    },

    mark_all_notifications_read() {
      this.notifications.forEach((n) => {
        n.read = true;
      });
    },

    clear_notifications() {
      this.notifications = [];
    },
  },
});
