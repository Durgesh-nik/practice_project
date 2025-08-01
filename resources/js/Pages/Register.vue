<template>
    <v-container class="fill-height" fluid>
        <v-row align="center" justify="center">
            <v-col cols="12" sm="8" md="6" lg="4">
                <v-card class="pa-6 rounded-xl elevation-6">
                    <v-card-title class="text-h5 text-center">
                        Register
                    </v-card-title>

                    <v-card-text>
                        <v-form ref="registerForm" v-model="isValid" @submit.prevent="register">
                            <BasicInputComponent label="Name" v-model="form.name" prepend-icon="mdi-account"
                                :rules="[v => !!v || 'Name is required']" />

                            <BasicInputComponent label="Email" type="email" v-model="form.email"
                                prepend-icon="mdi-email" :rules="[v => !!v || 'Email is required']" />

                            <BasicInputComponent label="Password" type="password" v-model="form.password"
                                prepend-icon="mdi-lock" :rules="[v => !!v || 'Password is required']" />

                            <v-btn type="submit" color="primary" block class="mt-4">
                                Register
                            </v-btn>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </v-container>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import axios from 'axios'
import BasicInputComponent from '@/components/BasicInputComponent.vue'
import { useRouter } from 'vue-router'
// import { useToast } from 'vue-toastification'
import { toast } from 'vue3-toastify';

const form = reactive({
    name: '',
    email: '',
    password: '',
})

const router = useRouter()
// const toast = useToast()

const isValid = ref(false)
const registerForm = ref(null)

const errors = ref(null)
const loading = ref(false)

// onMounted(() => {
//     toast.success('Registered! Please check your email.')
// })


async function register() {
    // validate form
    const formIsValid = await registerForm.value.validate()

    if (!formIsValid.valid) {
        console.log('Form is invalid')
        return
    }
    try {
        loading.value = true
        const response = await axios.post('api/register', {
            name: form.name,
            email: form.email,
            password: form.password,
        })

        // console.log("User registerted: ", response.data)

        // reset form and navigate

        // registerForm.value.reset();
        errors.value = null;
        // alert('registeration successful');
        router.push('/login');
    } catch (error) {
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors
        } else {
            errors.value = { general: ['Something went wrong'] }
        }
        console.error('Registeration Failed:', error);
    } finally {
        loading.value = false
    }
}
</script>
