<template>
    <v-container class="fill-height" fluid>
        <v-row align="center" justify="center">
            <v-col cols="12" sm="8" md="6" lg="4">
                <v-card class="pa-6 rounded-xl elevation-6">
                    <v-card-title class="text-h5 text-center">
                        Login
                    </v-card-title>

                    <v-card-text>
                        <v-form ref="loginForm" v-model="isValid" @submit.prevent="login">
                            <BasicInputComponent label="Email" type="email" v-model="form.email"
                                prepend-icon="mdi-email" :rules="[v => !!v || 'Email is required']" />

                            <BasicInputComponent label="Password" type="password" v-model="form.password"
                                prepend-icon="mdi-lock" :rules="[v => !!v || 'Password is required']" />
                            <v-btn :loading="loading" block color="primary" type="submit" class="mt-4">
                                Login
                            </v-btn>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';
import BasicInputComponent from '@/components/BasicInputComponent.vue';
import { useRouter } from 'vue-router';


const router = useRouter()
const loginForm = ref(null)
const isValid = ref(false)
const loading = ref(false)
const error = ref(null)

const form = reactive({
    email: '',
    password: '',
})

async function login() {
    const formResult = await loginForm.value.validate()
    if (!formResult.valid)
        return

    try {
        loading.value = true
        error.value = null

        const response = await axios.post('/api/login', {
            email: form.email,
            password: form.password,
        })

        const token = response.data.token
        const user = response.data.user

        //save token in local storage
        localStorage.setItem('access_token', token)
        localStorage.setItem('user', JSON.stringify(user))

        //Optionally setup default Axios Header
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

        // ✅ Dynamically import Echo after token is stored
        const { default: Echo } = await import('../echo.js')
        window.Echo = Echo // optional, in case you want it globally available


        // 🔁 Redirect based on role
        if (user.role === 'admin') {
            router.push('/admin/dashboard')
        } else {
            router.push('/home') // or '/user/dashboard' or your default path
        }
    } catch (err) {
        error.value = err.response?.data?.error || 'Login FAiled Please check the crendentials.'
    } finally {
        loading.value = false
    }
}


</script>
