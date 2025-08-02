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

const props = defineProps({
    userId: {
        type: [String, Number],
        required: true,
    },
})

const userId = props.userId
const notifications = ref([])

const unreadCount = computed(() =>
    notifications.value.filter((n) => !n.read_at).length
)

function initNotificationChannel() {
    const echoInstance = window.Echo // ✅ safely get Echo instance after login
    if (!echoInstance || typeof echoInstance.private !== 'function') {
        console.warn('⚠️ Echo is not initialized yet or invalid')
        return
    }

    const channel = echoInstance.private(`App.Models.User.${userId}`)

    channel.notification((notification) => {
        console.log('🔔 Notification received:', notification)
        if (notification.read_at === undefined) {
            notification.read_at = null
        }
        notification.data = notification.data || {}
        notifications.value.unshift(notification)
    })

    channel.listen(
        '.Illuminate\\Notifications\\Events\\BroadcastNotificationCreated',
        (e) => {
            console.log('🧾 Raw notification event received:', e)
        }
    )
}

onMounted(() => {
    // Delay to wait for Echo instance after login
    const checkEcho = setInterval(() => {
        if (window.Echo && typeof window.Echo.private === 'function') {
            clearInterval(checkEcho)
            initNotificationChannel()
        }
    }, 300)
})
</script>


<style scoped>
/* Optional: custom styles */
</style>
