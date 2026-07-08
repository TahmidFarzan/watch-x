<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faInfo, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import {
    showPassword,
    showConfirmPassword,
    showCurrentPassword,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
    toggleCurrentPasswordVisibility
} from '@/composables/usePassword'

import 'vue-tel-input/vue-tel-input.css'

FontAwesomeLibrary.add(faInfo, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const activeTab = ref('account')

const { user } = defineProps({
    user: Object,
})

const accountUpdateForm = useForm({
    name: user?.name || '',
    email: user?.email || '',
    password: '',
    current_password: '',
    password_confirmation: '',
    change_password: false
})

function validateForm() {
    accountUpdateForm.clearErrors()
    let valid = true

    if (!accountUpdateForm.name || accountUpdateForm.name.trim() === '') {
        accountUpdateForm.setError('name', 'Name is required.')
        valid = false
    } else if (accountUpdateForm.name.length > 200) {
        accountUpdateForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!accountUpdateForm.email || accountUpdateForm.email.trim() === '') {
        accountUpdateForm.setError('email', 'Email is required.')
        valid = false
    } else if (accountUpdateForm.email.length > 200) {
        accountUpdateForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!accountUpdateForm.password || accountUpdateForm.password.trim() === '') {
        accountUpdateForm.setError('password', 'Password is required.')
        valid = false
    }

    if (!accountUpdateForm.current_password || accountUpdateForm.current_password.trim() === '') {
        accountUpdateForm.setError('current_password', 'Current password is required.')
        valid = false
    }

    if (!accountUpdateForm.password_confirmation || accountUpdateForm.password_confirmation.trim() === '') {
        accountUpdateForm.setError('password', 'Password confirmation is required.')
        valid = false
    }

    return valid
}

function handleAccountUpdate() {
    if (accountUpdateForm.processing) return
    if (!validateForm()) return
    const payload = {
        ...accountUpdateForm.data(),
        ...{ _method: 'patch' },
    };

    intertiaJsRoute.post(route('auth-user.account.update'), payload, {
        forceFormData: true,
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            accountUpdateForm.clearErrors();
            accountUpdateForm.processing = false;
        },
        onError: (errors) => {
            accountUpdateForm.clearErrors()
            accountUpdateForm.setError(errors);
            accountUpdateForm.processing = false;
        },
    });
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Account', active: true },
            ],
        })
    )
})
</script>

<template>

    <Head title="Account" />
    <div class="dynamic-page auth-user-account-page">
        <div class="border border-1 rounded-2 p-2">
            <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'account' }"
                        @click="activeTab = 'account'">Account</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'account-update' }"
                        @click="activeTab = 'account-update'">Account Update</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'activity-log' }"
                        @click="activeTab = 'activity-log'">Activity Log</button>
                </li>
            </ul>

            <div class="tab-content">
                <div v-show="activeTab === 'account'" class="tab-pane fade show active">
                    <div class="p-3 text-muted">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <img :src="user?.profile_image_url || '/uploads/icons/auth/user.png'" class="img-fluid">
                            </div>
                            <div class="col-md-9">
                                <div class="row mb-2 ">
                                    <div class="col-sm-4">
                                        <strong>Name:</strong>
                                    </div>
                                    <div class="col-sm-8">{{ user?.name }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Email:</strong></div>
                                    <div class="col-sm-8">{{ user?.email || 'N/A' }}</div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Email verify at:</strong></div>
                                    <div class="col-sm-8">
                                        {{
                                            user?.email_verified_at ?
                                                formatDateTime(user.email_verified_at) : 'Not verify'
                                        }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-show="activeTab === 'account-update'" class="tab-pane fade show active">
                    <div class="p-3">
                        <form @submit.prevent="handleAccountUpdate" name="update_account" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">
                                        Name <span class="text-danger">*</span>
                                    </label>
                                    <input v-model="accountUpdateForm.name" type="text" class="form-control"
                                        :class="{ 'is-invalid': accountUpdateForm.errors.name }">
                                    <div class="invalid-feedback d-block">
                                        {{ accountUpdateForm.errors.name }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input v-model="accountUpdateForm.email" type="email" class="form-control"
                                        :class="{ 'is-invalid': accountUpdateForm.errors.email }">
                                    <div class="invalid-feedback d-block">
                                        {{ accountUpdateForm.errors.email }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label text-muted">Change password</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            v-model="accountUpdateForm.change_password">
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>

                                <div v-if="accountUpdateForm.change_password" class="col-md-12">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label text-muted">
                                                Current password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">

                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    @click="toggleCurrentPasswordVisibility">
                                                    <FontAwesomeIcon
                                                        :icon="showCurrentPassword ? 'eye-slash' : 'eye'" />
                                                </button>

                                                <input id="currentPassword"
                                                    :type="showCurrentPassword ? 'text' : 'password'"
                                                    v-model="accountUpdateForm.current_password"
                                                    placeholder="Enter password"
                                                    :required="accountUpdateForm.change_password" class="form-control"
                                                    :class="{ 'is-invalid': accountUpdateForm.errors.current_password }">
                                                <div class="invalid-feedback d-block">
                                                    {{ accountUpdateForm.errors.current_password }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6"></div>

                                        <div class="col-md-6">
                                            <label class="form-label text-muted">
                                                New password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">

                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    @click="togglePasswordVisibility">
                                                    <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                                                </button>

                                                <input id="password" :type="showPassword ? 'text' : 'password'"
                                                    v-model="accountUpdateForm.password" placeholder="Enter password"
                                                    :required="accountUpdateForm.change_password" class="form-control"
                                                    :class="{ 'is-invalid': accountUpdateForm.errors.password }">
                                                <div class="invalid-feedback d-block">
                                                    {{ accountUpdateForm.errors.password }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label text-muted">
                                                Confirm new password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">

                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    @click="toggleConfirmPasswordVisibility">
                                                    <FontAwesomeIcon
                                                        :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                                                </button>

                                                <input id="passwordConfirmation"
                                                    :type="showConfirmPassword ? 'text' : 'password'"
                                                    v-model="accountUpdateForm.password_confirmation"
                                                    placeholder="Confirm password"
                                                    :required="accountUpdateForm.change_password" class="form-control"
                                                    :class="{ 'is-invalid': accountUpdateForm.errors.password_confirmation }">
                                                <div class="invalid-feedback d-block">
                                                    {{ accountUpdateForm.errors.password_confirmation }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" :disabled="accountUpdateForm.processing"
                                        class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm me-2"
                                            v-if="accountUpdateForm.processing" role="status" aria-hidden="true"></span>
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div v-show="activeTab === 'activity-log'" class="tab-pane fade show active">
                    <div class="p-2">
                        <RecentActivities :model-type="'user'" :model="user" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
