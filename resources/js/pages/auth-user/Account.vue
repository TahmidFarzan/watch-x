<template>

    <Head title="Account" />
    <div class="dynamic-page">
        <BCard>
            <BTabs fill lazy>
                <BTab title="Account">
                    <div class="p-3">
                        <BRow class="g-3">
                            <BCol md="3">
                                <BImg :src="record?.profile_image?.media_urll || '/uploads/icons/auth/user.png'" fluid
                                    rounded />
                            </BCol>
                            <BCol md="9">
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Name:</strong></BCol>
                                    <BCol sm="8">{{ record?.name }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Email:</strong></BCol>
                                    <BCol sm="8">{{ record?.email || 'Not added' }}</BCol>
                                </BRow>

                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Email verify at:</strong></BCol>
                                    <BCol sm="8">{{ record?.email_verified_at ? formatDateTime(record.email_verified_at)
                                        :
                                        'Not verify' }}</BCol>
                                </BRow>
                            </BCol>
                        </BRow>
                    </div>
                </BTab>

                <BTab title="Account Update">
                    <div class="p-3">
                        <BForm @submit.prevent="handleAccountUpdate" name="update_account" method="post">
                            <BRow class="g-3">
                                <BCol md="6">
                                    <BFormGroup>
                                        <template #label>
                                            Name <span class="text-danger">*</span>
                                        </template>
                                        <BFormInput v-model="accountUpdateForm.name" type="text"
                                            :state="accountUpdateForm.errors.name ? false : null" />
                                        <BFormInvalidFeedback v-if="accountUpdateForm.errors.name">
                                            {{ accountUpdateForm.errors.name }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup>
                                        <template #label>
                                            Email <span class="text-danger">*</span>
                                        </template>
                                        <BFormInput v-model="accountUpdateForm.email" type="email"
                                            :state="accountUpdateForm.errors.email ? false : null" />
                                        <BFormInvalidFeedback v-if="accountUpdateForm.errors.email">
                                            {{ accountUpdateForm.errors.email }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup label="Change password">
                                        <BFormCheckbox v-model="accountUpdateForm.change_password" switch>
                                        </BFormCheckbox>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="12" v-if="accountUpdateForm.change_password">
                                    <BRow class="g-3">
                                        <BCol md="6">
                                            <BFormGroup>
                                                <template #label>
                                                    Current password <span class="text-danger">*</span>
                                                </template>
                                                <BInputGroup>
                                                    <template #append>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                            @click="toggleCurrentPasswordVisibility">
                                                            <FontAwesomeIcon
                                                                :icon="showCurrentPassword ? 'eye-slash' : 'eye'" />
                                                        </button>
                                                    </template>
                                                    <BFormInput id="currentPassword"
                                                        :type="showCurrentPassword ? 'text' : 'password'"
                                                        v-model="accountUpdateForm.current_password"
                                                        placeholder="Enter password"
                                                        :state="accountUpdateForm.errors.current_password ? false : null"
                                                        :required="accountUpdateForm.change_password" />
                                                    <BFormInvalidFeedback
                                                        v-if="accountUpdateForm.errors.current_password">
                                                        {{ accountUpdateForm.errors.current_password }}
                                                    </BFormInvalidFeedback>
                                                </BInputGroup>
                                            </BFormGroup>
                                        </BCol>

                                        <BCol md="6"></BCol>

                                        <BCol md="6">
                                            <BFormGroup>
                                                <template #label>
                                                    New password <span class="text-danger">*</span>
                                                </template>
                                                <BInputGroup>
                                                    <template #append>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                            @click="togglePasswordVisibility">
                                                            <FontAwesomeIcon
                                                                :icon="showPassword ? 'eye-slash' : 'eye'" />
                                                        </button>
                                                    </template>
                                                    <BFormInput id="password" :type="showPassword ? 'text' : 'password'"
                                                        v-model="accountUpdateForm.password"
                                                        placeholder="Enter password"
                                                        :state="accountUpdateForm.errors.password ? false : null"
                                                        :required="accountUpdateForm.change_password" />
                                                    <BFormInvalidFeedback v-if="accountUpdateForm.errors.password">
                                                        {{ accountUpdateForm.errors.password }}
                                                    </BFormInvalidFeedback>
                                                </BInputGroup>
                                            </BFormGroup>
                                        </BCol>

                                        <BCol md="6">
                                            <BFormGroup label="Confirm new password">
                                                <template #label>
                                                    Confirm new password <span class="text-danger">*</span>
                                                </template>
                                                <BInputGroup>
                                                    <template #append>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                            @click="toggleConfirmPasswordVisibility">
                                                            <FontAwesomeIcon
                                                                :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                                                        </button>
                                                    </template>
                                                    <BFormInput id="passwordConfirmation"
                                                        :type="showConfirmPassword ? 'text' : 'password'"
                                                        v-model="accountUpdateForm.password_confirmation"
                                                        placeholder="Confirm password"
                                                        :state="accountUpdateForm.errors.password_confirmation ? false : null"
                                                        :required="accountUpdateForm.change_password" />
                                                    <BFormInvalidFeedback
                                                        v-if="accountUpdateForm.errors.password_confirmation">
                                                        {{ accountUpdateForm.errors.password_confirmation }}
                                                    </BFormInvalidFeedback>
                                                </BInputGroup>
                                            </BFormGroup>
                                        </BCol>
                                    </BRow>
                                </BCol>

                                <BCol md="12">
                                    <BButton type="submit" variant="primary" :disabled="accountUpdateForm.processing">
                                        <BSpinner small class="me-2" v-if="accountUpdateForm.processing" />
                                        Update
                                    </BButton>
                                </BCol>
                            </BRow>
                        </BForm>
                    </div>
                </BTab>

                <BTab title="Activity Log">
                    <div class="p-2">
                        <RecentActivities :model-slug="'user'" :model="record" />
                    </div>
                </BTab>
            </BTabs>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { onMounted, nextTick, inject } from 'vue'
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

import 'vue-select/dist/vue-select.css'
import 'vue-tel-input/vue-tel-input.css'

FontAwesomeLibrary.add(faInfo, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({ record: Object })

const accountUpdateForm = useForm({
    name: props.record?.name || '',
    email: props.record?.email || '',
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

    intertiaJsRoute.post(route('auth-record.account.update'), payload, {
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

    pageReady.value = true
})
</script>
