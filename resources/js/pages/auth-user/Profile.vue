<template>

    <Head title="Profile" />
    <div class="dynamic-page auth-user-profile-page">
        <div class="card shadow-sm"><div class="card-body">
            <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
                    <li class="nav-item" role="presentation"><button type="button" class="nav-link" :class="{ active: activeTab === 'profile' }" @click="activeTab = 'profile'">Profile</button></li>
                    <li class="nav-item" role="presentation"><button type="button" class="nav-link" :class="{ active: activeTab === 'profile-update' }" @click="activeTab = 'profile-update'">Profile Update</button></li>
                    <li class="nav-item" role="presentation"><button type="button" class="nav-link" :class="{ active: activeTab === 'activity-log' }" @click="activeTab = 'activity-log'">Activity Log</button></li>
                </ul>
                <div class="tab-content">
                    <div v-show="activeTab === 'profile'" class="tab-pane fade show active">
<div class="p-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <img :src="user?.profile_image_url || '/uploads/icons/auth/user.png'" class="img-fluid">
                            </div>
                            <div class="col-md-9">
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Name:</strong></div>
                                    <div class="col-sm-8">{{ user?.name }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Gender:</strong></div>
                                    <div class="col-sm-8">{{ user?.gender || 'N/A' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Marital Status:</strong></div>
                                    <div class="col-sm-8">{{ user?.marital_status || 'N/A' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Mobile:</strong></div>
                                    <div class="col-sm-8">{{ user?.mobile || 'N/A' }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Birth Date:</strong></div>
                                    <div class="col-sm-8">{{ user?.birth_date || 'N/A' }}</div>
                                </div>
                                <div v-if="user?.birth_date" class="row mb-2">
                                    <div class="col-sm-4"><strong>Age:</strong></div>
                                    <div class="col-sm-8">{{ user?.age }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-sm-4"><strong>Profession:</strong></div>
                                    <div class="col-sm-8">{{ user?.profession || 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div v-show="activeTab === 'profile-update'" class="tab-pane fade show active">
<div class="p-3">
                        <form @submit.prevent="handleProfileUpdate" name="profileUpdateForm" enctype="multipart/form-data" method="post">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Name <span class="text-danger">*</span>
                                        </label>
                                        <input v-model="profileUpdateForm.name" type="text" class="form-control" :class="{ 'is-invalid': profileUpdateForm.errors.name }">
                                        <div class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.name }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">Birth Date</label>
                                        <input v-model="profileUpdateForm.birth_date" type="date" class="form-control" :class="{ 'is-invalid': profileUpdateForm.errors.birth_date }">
                                        <div class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.birth_date }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Gender <span class="text-danger">*</span>
                                        </label>
                                        <SelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.genders')" :multiple="false" fieldName="gender"
                                            :selectedItem="profileUpdateForm.gender" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" />
                                        <div v-if="profileUpdateForm.errors.gender" class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.gender }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">Religion</label>
                                        <label class="form-label">
                                            Religion <span class="text-danger">*</span>
                                        </label>

                                        <SelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.religions')" :multiple="false" fieldName="religion"
                                            :selectedItem="profileUpdateForm.religion" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" />
                                        <div v-if="profileUpdateForm.errors.religion" class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.religion }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Marital Status <span class="text-danger">*</span>
                                        </label>
                                        <SelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.marital-statuses')" :multiple="false" fieldName="marital_status"
                                            :selectedItem="profileUpdateForm.marital_status" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" />
                                        <div v-if="profileUpdateForm.errors.marital_status"
                                            class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.marital_status }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">Mobile</label>
                                        <VueTelInput v-model="profileUpdateForm.mobile"
                                            :state="profileUpdateForm.errors.mobile ? false : null"
                                            :class="{ 'is-invalid': profileUpdateForm.errors.mobile }"
                                            placeholder="Enter mobile number" mode="international" :autoFormat="true"
                                            :disabledFetchingCountry="true" :dropdownOptions="{
                                                showDialCodeInList: true,
                                                showDialCodeInSelection: true,
                                                showFlags: true,
                                                showSearchBox: true,
                                                searchBoxPlaceholder: 'Search country...'
                                            }" />
                                        <div class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.mobile }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">Profession</label>
                                        <input v-model="profileUpdateForm.profession" placeholder="Enter profession" class="form-control" :class="{ 'is-invalid': profileUpdateForm.errors.profession }">
                                        <div class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.profession }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3"><label class="form-label">Profile Image</label>
                                        <input v-model="profileUpdateForm.profile_image_url" placeholder="Enter profile image url" class="form-control" :class="{ 'is-invalid': profileUpdateForm.errors.profile_image_url }">
                                        <div class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.profile_image_url }}
                                        </div>
                                        <p class=" text-sm text-muted">
                                            Please upload image to a free image server like <b>
                                                <a href="https://imgbb.com/">Imgbb</a>
                                            </b>
                                            and add the direct link here.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" :disabled="profileUpdateForm.processing" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm me-2" v-if="profileUpdateForm.processing" role="status" aria-hidden="true"></span>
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
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { VueTelInput } from 'vue-tel-input'

import { formatDate } from '@/composables/useDateTime'

import 'vue-tel-input/vue-tel-input.css'

defineOptions({ layout: Layout })

const activeTab = ref('profile')

const { user } = defineProps({
    user: Object,
})

const profileUpdateForm = useForm({
    name: user?.name || null,
    gender: user?.gender || null,
    religion: user?.religion || null,
    birth_date: user?.birth_date ? formatDate(user?.birth_date,'Y-m-d') : null,
    profession: user?.profession || null,
    marital_status: user?.marital_status || null,
    mobile: user?.mobile || null,
    profile_image_url: user?.profile_image_url,
})

function validateForm() {
    profileUpdateForm.clearErrors()
    let valid = true

    if (!profileUpdateForm.name || profileUpdateForm.name.trim() === '') {
        profileUpdateForm.setError('name', 'Name is required.')
        valid = false
    } else if (profileUpdateForm.name.length > 200) {
        profileUpdateForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!profileUpdateForm.gender || profileUpdateForm.gender.trim() === '') {
        profileUpdateForm.setError('gender', 'Gender is required.')
        valid = false
    }

    if (!profileUpdateForm.marital_status || profileUpdateForm.marital_status.trim() === '') {
        profileUpdateForm.setError('marital_status', 'Marital status is required.')
        valid = false
    }

    if (!profileUpdateForm.religion || profileUpdateForm.religion.trim() === '') {
        profileUpdateForm.setError('religion', 'Religion is required.')
        valid = false
    }

    return valid
}

function handleProfileUpdate() {
    if (profileUpdateForm.processing) return
    if (!validateForm()) return
    const payload = {
        ...profileUpdateForm.data(),
        ...{ _method: 'patch' },
    };

    intertiaJsRoute.post(route('auth-user.profile.update'), payload, {
        forceFormData: true,
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            profileUpdateForm.clearErrors();
            profileUpdateForm.processing = false;
        },
        onError: (errors) => {
            profileUpdateForm.clearErrors()
            profileUpdateForm.setError(errors);
            profileUpdateForm.processing = false;
        },
    });
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Profile', active: true },
            ],
        })
    )


})
</script>
