<template>
    <Head title="Register" />
    <div class="dynamic-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <BCard class="shadow-sm p-4 card-register">

                <div class="text-center mb-4">
                    <BImg src="/uploads/icons/auth/register.png" alt="Register" width="72" class="mb-3" />
                    <h2 class="h4 text-success">Create Account</h2>
                    <p class="text-muted small">Fill in your details to get started.</p>
                </div>

                <BForm @submit.prevent="handleRegister">
                    <BFormGroup class="mb-3">
                        <BFormInput id="name" v-model="registerForm.name" type="text" placeholder="Your full name"
                            :state="registerForm.errors.name ? false : null" autofocus />
                        <BFormInvalidFeedback v-if="registerForm.errors.name">
                            {{ registerForm.errors.name }}
                        </BFormInvalidFeedback>
                    </BFormGroup>

                    <BFormGroup class="mb-3">
                        <BFormInput id="email" v-model="registerForm.email" type="email" placeholder="example@email.com"
                            :state="registerForm.errors.email ? false : null" />
                        <BFormInvalidFeedback v-if="registerForm.errors.email">
                            {{ registerForm.errors.email }}
                        </BFormInvalidFeedback>
                    </BFormGroup>

                    <BInputGroup class="mb-3 position-relative">
                        <template #append>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </template>
                        <BFormInput id="password" :type="showPassword ? 'text' : 'password'"
                            v-model="registerForm.password" placeholder="Enter password"
                            :state="registerForm.errors.password ? false : null" />
                        <BFormInvalidFeedback v-if="registerForm.errors.password">
                            {{ registerForm.errors.password }}
                        </BFormInvalidFeedback>
                    </BInputGroup>

                    <BInputGroup class="mb-4 position-relative">
                        <template #append>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </template>
                        <BFormInput id="passwordConfirmation" :type="showConfirmPassword ? 'text' : 'password'"
                            v-model="registerForm.password_confirmation" placeholder="Confirm password"
                            :state="registerForm.errors.password_confirmation ? false : null" />
                        <BFormInvalidFeedback v-if="registerForm.errors.password_confirmation">
                            {{ registerForm.errors.password_confirmation }}
                        </BFormInvalidFeedback>
                    </BInputGroup>

                    <BButton type="submit" variant="primary"
                        class="w-100 d-flex align-items-center justify-content-center"
                        :disabled="registerForm.processing">
                        <BSpinner small class="me-2" v-if="registerForm.processing" label="Registering..." />
                        {{ registerForm.processing ? 'Registering...' : 'Register' }}
                    </BButton>
                </BForm>

                <div class="mt-3 text-center small">
                    Already have an account?
                    <BLink :href="route('login')" class="text-dark">Log in here</BLink>
                </div>
            </BCard>
        </div>
    </div>
</template>

<script setup>
import layout from '@/Pages/Layouts/PublicLayout.vue'

import { onMounted, inject  } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import {
    showPassword,
    showConfirmPassword,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
} from '@/Composables/usePassword'

FontAwesomeLibrary.add(faEye, faEyeSlash)

defineOptions({ layout })

const pageReady = inject("pageReady")

const registerForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

function validateForm() {
    registerForm.clearErrors()
    let valid = true

    if (!registerForm.name || registerForm.name.trim() === '') {
        registerForm.setError('name', 'Name is required.')
        valid = false
    } else if (registerForm.name.length > 200) {
        registerForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!registerForm.email || registerForm.email.trim() === '') {
        registerForm.setError('email', 'Email is required.')
        valid = false
    } else if (registerForm.email.length > 200) {
        registerForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!registerForm.password || registerForm.password.trim() === '') {
        registerForm.setError('password', 'Password is required.')
        valid = false
    }

    return valid
}

function handleRegister() {
    if (registerForm.processing) return
    if (!validateForm()) return
    registerForm.post(route('register.submit'), {
        preserveScroll: true,
        onSuccess: () => {
            registerForm.reset()
            registerForm.clearErrors()
        },
        onError: (errors) => {
            registerForm.clearErrors()
            registerForm.setError(errors)
        },
        onFinish: () => {
            registerForm.processing = false
        }
    })
}

onMounted(async () => {
    pageReady.value = true
})
</script>
