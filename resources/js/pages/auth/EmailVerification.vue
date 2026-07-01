<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { ref } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'
defineOptions({ layout })

const resending = ref(false)

function handleResendVerification() {
    if (resending.value) return
    resending.value = true

    intertiaJsRoute.post(route('email-verify.resend'), {}, {
        onFinish: () => {
            resending.value = false
        }
    })
}

</script>

<template>

    <Head title="Email verification" />

    <div class="dynamic-page auth-email-verification-page">
        <div class="row g-3">
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-info bg-opacity-25 p-4">
                <img :src="'/uploads/icons/auth/user-check.png'" alt="User check" class="img-fluid w-75">
            </div>

            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="text-primary mb-2">Verify Your Email</h2>
                        <p class="text-muted mb-2">
                            Before continuing, please check your email for a verification link.
                        </p>

                        <form @submit.prevent="handleResendVerification">
                            <button type="submit"
                                class="btn btn-primary w-100 d-flex justify-content-center align-items-center"
                                :disabled="resending" @click="handleResendVerification">
                                <span class="spinner-border spinner-border-sm me-2" v-if="resending" role="status"
                                    aria-hidden="true"></span>
                                {{ resending ? 'Resending...' : 'Resend Verification Email' }}
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
