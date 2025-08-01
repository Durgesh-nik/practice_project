<template>
    <div>
        <v-menu bottom left :close-on-content-click="false" offset-y>
            <template #activator="{ on, attrs }">
                <v-btn icon v-bind="attrs" v-on="on || {}" aria-label="Notifications">
                    <v-badge color="red" dot :content="unreadCount" overlap v-if="unreadCount > 0">
                        <v-icon>mdi-bell</v-icon>
                    </v-badge>
                    <v-icon v-else>mdi-bell</v-icon>
                </v-btn>
            </template>

            <v-card style="max-width: 300px; max-height: 400px; overflow-y: auto;">
                <v-list>
                    <v-list-item v-for="notif in notifications" :key="notif.id">
                        <div>{{ notif.data && notif.data.message ? notif.data.message : 'No message' }}</div>
                    </v-list-item>
                    <v-list-item v-if="notifications.length === 0">
                        <div style="padding:8px 16px;">No notifications</div>
                    </v-list-item>
                </v-list>
            </v-card>
        </v-menu>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import Echo from '../echo'

const props = defineProps({
    userId: {
        type: [String, Number],
        required: true
    }
})
const userId = props.userId

const notifications = ref([])

// Computed property for unread count
const unreadCount = computed(() =>
    notifications.value.filter(n => !n.read_at).length
)

onMounted(() => {
    Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
            // For standard Laravel notifications, there's no `read` property by default, but there is `read_at`
            if (notification.read_at === undefined) {
                notification.read_at = null
            }
            // Ensure data is always there
            notification.data = notification.data || {}
            notifications.value.unshift(notification)
        })
})
</script>

<style scoped>
/* Optional: custom styles */
</style>
