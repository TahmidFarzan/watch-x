<template>

    <Head title="Profile" />
    <div class="dynamic-page">
        <BCard>
            <BTabs fill lazy>
                <BTab title="Profile">
                    <div class="p-3">
                        <BRow class="g-3">
                            <BCol md="3">
                                <BImg :src="record?.profile_image_url || '/uploads/icons/auth/user.png'" fluid
                                    rounded />
                            </BCol>
                            <BCol md="9">
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Name:</strong></BCol>
                                    <BCol sm="8">{{ record?.name }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Gender:</strong></BCol>
                                    <BCol sm="8">{{ record?.gender || 'Not added' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Marital Status:</strong></BCol>
                                    <BCol sm="8">{{ record?.marital_status || 'Not added' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Mobile:</strong></BCol>
                                    <BCol sm="8">{{ record?.mobile || 'Not added' }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Birth Date:</strong></BCol>
                                    <BCol sm="8">{{ record?.birth_date || 'Not added' }}</BCol>
                                </BRow>
                                <BRow v-if="record?.birth_date" class="mb-2">
                                    <BCol sm="4"><strong>Age:</strong></BCol>
                                    <BCol sm="8">{{ record?.age }}</BCol>
                                </BRow>
                                <BRow class="mb-2">
                                    <BCol sm="4"><strong>Profession:</strong></BCol>
                                    <BCol sm="8">{{ record?.profession || 'Not added' }}</BCol>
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
                                        <VSelect v-model="profileUpdateForm.gender" :options="genderOptions"
                                            :reduce="opt => opt.value" @search="q => loadGenders(q)"
                                            :state="profileUpdateForm.errors.gender ? false : null"
                                            :loading="genderLoading"
                                            :class="{ 'is-invalid': profileUpdateForm.errors.gender }" label="label"
                                            placeholder="Select gender" />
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
                                        <VSelect v-model="profileUpdateForm.religion" :options="religionOptions"
                                            :reduce="opt => opt.value" @search="q => loadReligions(q)"
                                            :state="profileUpdateForm.errors.religion ? false : null"
                                            :loading="religionLoading"
                                            :class="{ 'is-invalid': profileUpdateForm.errors.religion }" label="label"
                                            placeholder="Select religion" />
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
                                        <VSelect v-model="profileUpdateForm.marital_status"
                                            :options="maritalStatusOptions" :reduce="opt => opt.value"
                                            @search="q => loadMaritalStatuses(q)"
                                            :state="profileUpdateForm.errors.marital_status ? false : null"
                                            :loading="maritalStatusLoading"
                                            :class="{ 'is-invalid': profileUpdateForm.errors.marital_status }"
                                            label="label" placeholder="Select marital status" />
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
                                        <BFormFile accept="image/*"
                                            @change="e => profileUpdateForm.profile_image = e.target.files[0]"
                                            :state="profileUpdateForm.errors.profile_image ? false : null" />
                                        <BFormInvalidFeedback v-if="profileUpdateForm.errors.profile_image">
                                            {{ profileUpdateForm.errors.profile_image }}
                                        </BFormInvalidFeedback>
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

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import VSelect from 'vue-select'
import { VueTelInput } from 'vue-tel-input'

import {
    fetchGenders,
    fetchReligions,
    fetchMaritalStatuses,
} from '@/composables/useSystemApi'

import 'vue-select/dist/vue-select.css'
import 'vue-tel-input/vue-tel-input.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const genderOptions = ref([])
const genderLoading = ref(false)

const religionOptions = ref([])
const religionLoading = ref(false)

const maritalStatusOptions = ref([])
const maritalStatusLoading = ref(false)

const props = defineProps({ record: Object })

const profileUpdateForm = useForm({
    name: props.record?.name || '',
    gender: props.record?.gender || '',
    religion: props.record?.religion || '',
    birth_date: props.record?.birth_date || '',
    profession: props.record?.profession || '',
    marital_status: props.record?.marital_status || '',
    mobile: props.record?.mobile || '',
    profile_image: null,
})

async function loadGenders(search = '') {
    genderLoading.value = true
    genderOptions.value = await fetchGenders({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    genderLoading.value = false
}

async function loadReligions(search = '') {
    religionLoading.value = true
    religionOptions.value = await fetchReligions({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    religionLoading.value = false
}

async function loadMaritalStatuses(search = '') {
    maritalStatusLoading.value = true
    maritalStatusOptions.value = await fetchMaritalStatuses({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    maritalStatusLoading.value = false
}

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
    await Promise.all([
        loadGenders(),
        loadReligions(),
        loadMaritalStatuses()
    ])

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
