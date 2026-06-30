<template>

    <Head :title="isUpdate ? `${user?.name}` + ' edit' : 'Client create'" />

    <div class="dynamic-page back-office-users-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${user?.name}` + ' edit' : 'Client create'</div><div class="card-body">
            <form @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.name" type="text" class="form-control" :class="{ 'is-invalid': saveForm.errors.name }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.name }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.email" type="email" class="form-control" :class="{ 'is-invalid': saveForm.errors.email }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.email }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Birth Date</label>
                            <input v-model="saveForm.birth_date" type="date" class="form-control" :class="{ 'is-invalid': saveForm.errors.birth_date }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.birth_date }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Gender <span class="text-danger">*</span>
                            </label>
                            <SelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.genders')"
                                :multiple="false" fieldName="gender" :selectedItem="saveForm.gender"
                                selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                placeholder="Select" error="" />
                            <div v-if="saveForm.errors.gender" class="invalid-feedback d-block">
                                {{ saveForm.errors.gender }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Religion</label>
                            <label class="form-label">
                                Religion <span class="text-danger">*</span>
                            </label>

                            <SelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.religions')"
                                :multiple="false" fieldName="religion" :selectedItem="saveForm.religion"
                                selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                placeholder="Select" error="" />
                            <div v-if="saveForm.errors.religion" class="invalid-feedback d-block">
                                {{ saveForm.errors.religion }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Marital Status <span class="text-danger">*</span>
                            </label>
                            <SelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.marital-statuses')"
                                :multiple="false" fieldName="marital_status" :selectedItem="saveForm.marital_status"
                                selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                placeholder="Select" error="" />
                            <div v-if="saveForm.errors.marital_status" class="invalid-feedback d-block">
                                {{ saveForm.errors.marital_status }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Mobile</label>
                            <VueTelInput v-model="saveForm.mobile" :state="saveForm.errors.mobile ? false : null"
                                :class="{ 'is-invalid': saveForm.errors.mobile }" placeholder="Enter mobile number"
                                mode="international" :autoFormat="true" :disabledFetchingCountry="true"
                                :dropdownOptions="{
                                    showDialCodeInList: true,
                                    showDialCodeInSelection: true,
                                    showFlags: true,
                                    showSearchBox: true,
                                    searchBoxPlaceholder: 'Search country...'
                                }" />
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.mobile }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Profession</label>
                            <input v-model="saveForm.profession" placeholder="Enter profession" class="form-control" :class="{ 'is-invalid': saveForm.errors.profession }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.profession }}
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div v-if="authUser?.is_super_admin">

                            <label class="form-label fw-medium">
                                Super Admin
                            </label>

                            <div class="form-check form-switch">

                                <input v-model="saveForm.is_super_admin" class="form-check-input" type="checkbox"
                                    role="switch" >

                                <label class="form-check-label">

                                    {{
                                        saveForm.is_super_admin
                                            ? 'Yes'
                                            : 'No'
                                    }}

                                </label>

                            </div>

                        </div>
                    </div>

                    <div class="col-md-12">
                        <div v-if="!saveForm.is_super_admin">

                            <SelectByGroupApi :selectedItem="saveForm.user_permission_ids"
                                fieldName="user_permission_ids" :form="saveForm"
                                :apiUrl="route('search.user-permissions-by-group')" apiLabelKey="access"
                                apiValueKey="id" :isRequired="!saveForm.is_super_admin"
                                defaultLabel="User Permission" />

                            <div v-if="saveForm.errors.user_permission_ids" class="text-danger small mt-1">
                                {{ saveForm.errors.user_permission_ids }}
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Set as verify email</label>
                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.set_as_verify_email"><label class="form-check-label"></label></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Send verify email</label>
                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.send_verify_email"><label class="form-check-label"></label></div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Change password</label>
                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.change_password"><label class="form-check-label"></label></div>
                        </div>
                    </div>


                    <div v-if="saveForm.change_password" class="col-md-12">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        New password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                @click="togglePasswordVisibility">
                                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                                            </button>
                                        
                                        <input id="password" :type="showPassword ? 'text' : 'password'" v-model="saveForm.password" placeholder="Enter password" :required="saveForm.change_password" class="form-control" :class="{ 'is-invalid': saveForm.errors.password }">
                                        <div class="invalid-feedback d-block">
                                            {{ saveForm.errors.password }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">Confirm new password</label>
                                    <label class="form-label">
                                        Confirm new password <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                @click="toggleConfirmPasswordVisibility">
                                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                                            </button>
                                        
                                        <input id="passwordConfirmation" :type="showConfirmPassword ? 'text' : 'password'" v-model="saveForm.password_confirmation" placeholder="Confirm password" :required="saveForm.change_password" class="form-control" :class="{ 'is-invalid': saveForm.errors.password_confirmation }">
                                        <div class="invalid-feedback d-block">
                                            {{ saveForm.errors.password_confirmation }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3"><label class="form-label">Profile Image</label>
                            <input v-model="saveForm.profile_image_url" type="url" class="form-control" :class="{ 'is-invalid': saveForm.errors.profile_image_url }">

                            <p class=" text-sm text-muted">
                                Please upload image to a free image server like <b>
                                    <a href="https://imgbb.com/">Imgbb</a>
                                </b>
                                and add the direct link here.
                            </p>

                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.profile_image_url }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-outline-success btn-sm">
                            <span v-if="saveForm.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
                            Save
                        </button>
                    </div>
                </div>
            </form>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'
import SelectByGroupApi from '@/components/common/multi-select/SelectByGroupApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { VueTelInput } from 'vue-tel-input'

import { formatDate } from '@/composables/useDateTime'
import {
    showPassword,
    showConfirmPassword,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
} from '@/composables/usePassword'

import 'vue-tel-input/vue-tel-input.css'

FontAswasomeLibrary.add(faSave, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const authUser = inject('authUser')

const { user } = defineProps({
    user: Object,
})

const isUpdate = computed(() => !!user?.slug)

const saveForm = useForm({
    name: user?.name || null,
    email: user?.email || '',
    gender: user?.gender || null,
    religion: user?.religion || null,
    birth_date: user?.birth_date ? formatDate(user?.birth_date, 'Y-m-d') : null,
    profession: user?.profession || null,
    marital_status: user?.marital_status || null,
    mobile: user?.mobile || null,
    profile_image_url: user?.profile_image_url,

    password: null,
    password_confirmation: null,
    change_password: false,
    set_as_verify_email: false,
    send_verify_email: false,
    is_super_admin: user?.is_super_admin || false,
    user_permission_ids: user?.user_permissions?.map(item => item.id) || [],
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name', 'Name is required.')
        valid = false
    } else if (saveForm.name.length > 200) {
        saveForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!saveForm.email || saveForm.email.trim() === '') {
        saveForm.setError('email', 'Email is required.')
        valid = false
    } else if (saveForm.email.length > 200) {
        saveForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!saveForm.gender || saveForm.gender.trim() === '') {
        saveForm.setError('gender', 'Gender is required.')
        valid = false
    }

    if (!saveForm.marital_status || saveForm.marital_status.trim() === '') {
        saveForm.setError('marital_status', 'Marital status is required.')
        valid = false
    }

    if (!saveForm.religion || saveForm.religion.trim() === '') {
        saveForm.setError('religion', 'Religion is required.')
        valid = false
    }

    if (!saveForm.change_password && (saveForm.change_password == true)) {

        if (!saveForm.password || saveForm.password.trim() === '') {
            saveForm.setError('password', 'Password is required.')
            valid = false
        }

        if (!saveForm.password_confirmation || saveForm.password_confirmation.trim() === '') {
            saveForm.setError('password', 'Password confirmation is required.')
            valid = false
        }
    }

    return valid
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    saveForm.processing = true

    const requestConfig = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.reset()
            saveForm.clearErrors()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
        },
        onFinish: () => {
            saveForm.processing = false
        }
    }

    if (isUpdate.value) {
        intertiaJsRoute.post(
            route('back-office.users.update', { slug: user?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.users.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: "Users", href: route('back-office.users.index') },
                { text: (isUpdate.value ? `${user?.name}` + " edit" : 'Client create'), active: true }
            ],
        })
    )
})
</script>
