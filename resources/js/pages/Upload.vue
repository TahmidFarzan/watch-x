<template>

    <Head>
        <title>{{ upload?.name }}</title>
        <meta name="title" :content="upload?.seo_title" />
        <meta name="description" :content="upload?.seo_brief" />
        <meta name="keywords" :content="upload?.seo_keywords" />
        <link rel="canonical" :href="upload?.public_url" />

        <meta property="og:type" content="website" />
        <meta property="og:title" :content="upload?.seo_title || upload?.name" />
        <meta property="og:description" :content="upload?.seo_brief" />
        <meta property="og:url" :content="upload?.public_url" />
        <meta property="og:image" :content="upload?.feature_image_url" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="upload?.seo_title || upload?.name" />
        <meta name="twitter:description" :content="upload?.seo_brief" />
        <meta name="twitter:image" :content="upload?.social_thumbnail_url || upload?.feature_image_url" />
    </Head>

    <div class="dynamic-page">
        <BRow class="g-3">
            <BCol md="12">
                <BCard>
                    <BRow class="g-2" cols="1" cols-md="2">
                        <BCol>
                            <BlurImage v-if="upload?.feature_image_url" :src="upload?.feature_image_url" :width="480" />
                        </BCol>
                        <BCol>
                            <BRow class="g-2" cols="1" cols-md="1">
                                <BCol>
                                    <Badge :upload="upload" :showBadge="true" />
                                    <h3>{{ upload?.name }}</h3>
                                    <p v-if="upload?.brief" class="text-muted m-0">
                                        {{ upload?.brief }}
                                    </p>
                                    <p  v-if="upload?.released_date" class="text-muted m-0">
                                        <b>Released: </b>{{ formatDate (upload?.released_date) }}
                                    </p>
                                </BCol>

                                <BCol>
                                    <MetaView :upload="upload" :showUploadTag="true" />
                                </BCol>
                            </BRow>
                        </BCol>
                    </BRow>
                </BCard>
            </BCol>

            <BCol md="12" v-if="upload?.description">
                <BCard>
                    <h5>Description</h5>
                    <div v-html="upload?.description || 'N/A'"></div>
                </BCard>
            </BCol>

            <BCol md="12" v-if="upload?.upload_download_links">
                <BCard>
                    <h5 class="mb-3">Download links</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <div class="d-flex flex-wrap gap-2">
                            <BButton v-for="(uploadDownloadLink, index) in upload.upload_download_links" :key="uploadDownloadLink.id"
                                :variant="['primary', 'success', 'info', 'secondary'][index % 4]" size="sm" class="px-3"
                                :href="uploadDownloadLink?.url">
                                {{ `Download ${index + 1} : ${uploadDownloadLink?.name} (${uploadDownloadLink?.upload_download_resolution?.name})` }}
                            </BButton>
                        </div>
                    </div>
                </BCard>
            </BCol>

        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import MetaView from '@/components/common/upload/MetaView.vue'
import Badge from '@/components/common/upload/Badge.vue'
import BlurImage from '@/components/common/media/BlurImage.vue'

import { inject, onMounted, nextTick, computed, watch } from 'vue'
import { Head } from '@inertiajs/vue3'

import { formatDate } from '@/composables/useDateTime'

defineOptions({ layout: Layout })

const pageReady = inject('pageReady')


const { upload } = defineProps({
    upload: Object,
})

const uploadSchema = computed(() => {
    if (!upload) return null

    const serverUrls = upload?.upload_download_links?.map(s => s.url) || []

    const schema = {
        '@context': 'https://schema.org/',
        '@type': 'VideoObject',
        name: upload?.name,
        description: upload?.brief || upload?.description,
        url: upload?.public_url,
        contentUrl: serverUrls.length === 1 ? serverUrls[0] : serverUrls
    }

    schema.thumbnailUrl = upload?.feature_image_url || null

    return schema
})

const breadcrumbSchema = computed(() => {
    if (!upload?.nav_breadcrumbs?.length) return null
    return {
        '@context': 'https://schema.org/',
        '@type': 'BreadcrumbList',
        itemListElement: upload?.nav_breadcrumbs.map((crumb, index) => ({
            '@type': 'ListItem',
            position: index + 1,
            name: crumb.name,
            item: crumb.url
        }))
    }
})

function injectJsonLd(id, json) {
    let el = document.getElementById(id)
    if (!json) {
        if (el) el.remove()
        return
    }
    const data = JSON.stringify(json)
    if (!el) {
        el = document.createElement('script')
        el.type = 'application/ld+json'
        el.id = id
        document.head.appendChild(el)
    }
    el.textContent = data
}

watch([uploadSchema, breadcrumbSchema], ([p, b]) => {
    injectJsonLd('upload-schema', p)
    injectJsonLd('breadcrumb-schema', b)
}, { immediate: true })

onMounted(async () => {
    await nextTick()
    pageReady.value = true
})
</script>
