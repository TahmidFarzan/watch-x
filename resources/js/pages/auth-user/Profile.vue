<template>

    <Head title="Profile" />
    <div class="dynamic-page">
        <BCard>
            <BTabs fill lazy>
                <BTab title="Profile">
                    <div class="p-3">
                        <BRow class="g-3">
                            <BCol md="3">
                                <BImg :src="user?.profile_image_url || '/uploads/icons/auth/user.png'" fluid rounded />
                            </BCol>
                            <BCol md="9">
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Name:</strong></BCol>
                                    <BCol sm="8">{{ user?.name }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Gender:</strong></BCol>
                                    <BCol sm="8">{{ user?.gender || 'N/A' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Marital Status:</strong></BCol>
                                    <BCol sm="8">{{ user?.marital_status || 'N/A' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Mobile:</strong></BCol>
                                    <BCol sm="8">{{ user?.mobile || 'N/A' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Birth Date:</strong></BCol>
                                    <BCol sm="8">{{ user?.birth_date || 'N/A' }}</BCol>
                                </BRow>
                                <BRow v-if="user?.birth_date" class="mb-2">
                                    <BCol sm="4"><strong>Age:</strong></BCol>
                                    <BCol sm="8">{{ user?.age }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Profession:</strong></BCol>
                                    <BCol sm="8">{{ user?.profession || 'N/A' }}</BCol>
                                </BRow>
                            </BCol>
                        </BRow>
                    </div>
                </BTab>

                <BTab title="Profile Update">
                    <div class="p-3">
                        <BForm @submit.prevent="handleProfileUpdate" name="profileUpdateForm"
                            enctype="multipart/form-data" method="post">
                            <BRow class="g-3">
                                <BCol md="6">
                                    <BFormGroup>
                                        <template #label>
                                            Name <span class="text-danger">*</span>
                                        </template>
                                        <BFormInput v-model="profileUpdateForm.name" type="text"
                                            :state="profileUpdateForm.errors.name ? false : null" />
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.name">
                                            {{ profileUpdateForm.errors.name }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup label="Birth Date">
                                        <BFormInput v-model="profileUpdateForm.birth_date" type="date"
                                            :state="profileUpdateForm.errors.birth_date ? false : null" />
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.birth_date">
                                            {{ profileUpdateForm.errors.birth_date }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup>
                                        <template #label>
                                            Gender <span class="text-danger">*</span>
                                        </template>
                                        <MultiSelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.genders')" :multiple="false" fieldName="gender"
                                            :selectedItem="profileUpdateForm.gender" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" v-if="pageReady" />
                                        <div v-if="profileUpdateForm.errors.gender" class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.gender }}
                                        </div>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup label="Religion">
                                        <template #label>
                                            Religion <span class="text-danger">*</span>
                                        </template>

                                        <MultiSelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.religions')" :multiple="false" fieldName="religion"
                                            :selectedItem="profileUpdateForm.religion" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" v-if="pageReady" />
                                        <div v-if="profileUpdateForm.errors.religion" class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.religion }}
                                        </div>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup>
                                        <template #label>
                                            Marital Status <span class="text-danger">*</span>
                                        </template>
                                        <MultiSelectInfinityLoadingApi :form="profileUpdateForm"
                                            :apiUrl="route('search.marital-statuses')" :multiple="false" fieldName="marital_status"
                                            :selectedItem="profileUpdateForm.marital_status" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                            placeholder="Select" error="" v-if="pageReady" />
                                        <div v-if="profileUpdateForm.errors.marital_status"
                                            class="invalid-feedback d-block">
                                            {{ profileUpdateForm.errors.marital_status }}
                                        </div>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup label="Mobile">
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
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.mobile">
                                            {{ profileUpdateForm.errors.mobile }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="6">
                                    <BFormGroup label="Profession">
                                        <BFormInput v-model="profileUpdateForm.profession"
                                            :state="profileUpdateForm.errors.profession ? false : null"
                                            placeholder="Enter profession" />
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.profession">
                                            {{ profileUpdateForm.errors.profession }}
                                        </BFormInvalidFeedback>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="12">
                                    <BFormGroup label="Profile Image">
                                        <BFormInput v-model="profileUpdateForm.profile_image_url"
                                            :state="profileUpdateForm.errors.profile_image_url ? false : null"
                                            placeholder="Enter profile image url" />
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.profile_image_url">
                                            {{ profileUpdateForm.errors.profile_image_url }}
                                        </BFormInvalidFeedback>
                                        <p class=" text-sm text-muted">
                                            Please upload image to a free image server like <b>
                                                <BLink href="https://imgbb.com/">Imgbb</BLink>
                                            </b>
                                            and add the direct link here.
                                        </p>
                                    </BFormGroup>
                                </BCol>

                                <BCol md="12">
                                    <BButton type="submit" variant="primary" :disabled="profileUpdateForm.processing">
                                        <BSpinner small class="me-2" v-if="profileUpdateForm.processing" />
                                        Update
                                    </BButton>
                                </BCol>
                            </BRow>
                        </BForm>
                    </div>
                </BTab>

                <BTab title="Activity Log">
                    <div class="p-2">
                        <RecentActivities :model-type="'user'" :model="user" />
                    </div>
                </BTab>
            </BTabs>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MultiSelectInfinityLoadingApi from '@/components/common/multi-select/InfinityLoadingApi.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { VueTelInput } from 'vue-tel-input'

import { formatDate } from '@/composables/useDateTime'

import 'vue-tel-input/vue-tel-input.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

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

    pageReady.value = true
})
</script>
