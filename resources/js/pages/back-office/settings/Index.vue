<template>

    <Head title="Setting" />

    <div class="dynamic-page">
        <BCard>
            <BTabs>
                <!-- Queue Tab -->
                <BTab title="Queue">
                    <BCardText class="p-2">
                        <BLink :href="route('back-office.settings.queue.start')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="play" class="me-2" /> Start
                        </BLink>

                        <BLink :href="route('back-office.settings.queue.restart')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="rotate-left" class="me-2" /> Restart
                        </BLink>

                        <BLink :href="route('back-office.settings.queue.clear')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="broom" class="me-2" /> Clear
                        </BLink>

                        <BLink :href="route('back-office.settings.queue.flush')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="bolt" class="me-2" /> Flush
                        </BLink>

                        <BLink :href="route('back-office.settings.queue.monitor.stale')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="star" class="me-2" /> Stale
                        </BLink>

                        <BLink :href="route('back-office.settings.queue.monitor.purge')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="broom" class="me-2" /> Purge
                        </BLink>
                    </BCardText>
                </BTab>

                <!-- Schedule Tab -->
                <BTab title="Schedule">
                    <BCardText class="p-2">
                        <BLink :href="route('back-office.settings.schedule.start')" class="btn btn-primary m-2">
                            <FontAwesomeIcon icon="check" class="me-2" /> Start
                        </BLink>

                        <BLink :href="route('back-office.settings.schedule.stop')" class="btn btn-warning m-2">
                            <FontAwesomeIcon icon="xmark" class="me-2" /> Stop
                        </BLink>
                    </BCardText>
                </BTab>

                <!-- Sitemaps Tab -->
                <BTab title="Sitemaps">
                    <BCardText class="p-2">
                        <BListGroup>
                            <BListGroupItem>
                                <b>All Sitemaps:</b>
                                <div>
                                    <BLink :href="route('sitemaps.index')" target="_blank">
                                        {{ route('sitemaps.index') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Upload Categories Sitemap:</b>
                                <div>
                                    <BLink :href="route('sitemaps.upload-categories')" target="_blank">
                                        {{ route('sitemaps.upload-categories') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Upload Tags Sitemap:</b>
                                <div>
                                    <BLink :href="route('sitemaps.upload-tags')" target="_blank">
                                        {{ route('sitemaps.upload-tags') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>All Uploads Sitemap:</b>
                                <div>
                                    <BLink :href="route('sitemaps.uploads')" target="_blank">
                                        {{ route('sitemaps.uploads') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Latest Uploads Sitemap:</b>
                                <div>
                                    <BLink :href="route('sitemaps.latest-uploads')" target="_blank">
                                        {{ route('sitemaps.latest-uploads') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>
                        </BListGroup>
                    </BCardText>
                </BTab>

                <!-- Feeds Tab -->
                <BTab title="Feeds">
                    <BCardText class="p-2">
                        <BListGroup>
                            <BListGroupItem>
                                <b>All Uploads Feeds (RSS):</b>
                                <div>
                                    <BLink :href="route('feeds.uploads', 'rss')" target="_blank">
                                        {{ route('feeds.uploads', 'rss') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>All Uploads Feeds (Atom):</b>
                                <div>
                                    <BLink :href="route('feeds.uploads', 'atom')" target="_blank">
                                        {{ route('feeds.uploads', 'atom') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Latest Uploads Feeds (RSS):</b>
                                <div>
                                    <BLink :href="route('feeds.latest-uploads', 'rss')" target="_blank">
                                        {{ route('feeds.latest-uploads', 'rss') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Latest Uploads Feeds (Atom):</b>
                                <div>
                                    <BLink :href="route('feeds.latest-uploads', 'atom')" target="_blank">
                                        {{ route('feeds.latest-uploads', 'atom') }}
                                    </BLink>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Upload Category Feeds: (siteUrl: SiteUrl, feedType: [atom, rss], slug:
                                    CategorySlug)</b>
                                <div>
                                    <code>{siteUrl}/feeds/{feedType}/upload-categories/{slug}/uploads</code>
                                </div>
                            </BListGroupItem>

                            <BListGroupItem>
                                <b>Upload Tag Feeds: (siteUrl: SiteUrl, feedType: [atom, rss], slug: TagSlug)</b>
                                <div>
                                    <code>{siteUrl}/feeds/{feedType}/upload-tags/{slug}/uploads</code>
                                </div>
                            </BListGroupItem>
                        </BListGroup>
                    </BCardText>
                </BTab>

                <!-- Ads.txt Tab -->
                <BTab title="Ads.txt">
                    <BCardText class="p-2">
                        <BLink :href="route('back-office.settings.ads-txt.edit')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit Ads.txt
                        </BLink>
                    </BCardText>
                </BTab>

                <!-- Robots.txt Tab -->
                <BTab title="Robots.txt">
                    <BCardText class="p-2">
                        <BLink :href="route('back-office.settings.robots-txt.edit')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit Robots.txt
                        </BLink>
                    </BCardText>
                </BTab>
            </BTabs>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { onMounted, nextTick } from 'vue'
import { Head } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faPen,
    faStar,
    faPlay,
    faBroom,
    faBolt,
    faRotateLeft,
    faCheck,
    faXmark,
} from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(
    faPen,
    faStar,
    faPlay,
    faBroom,
    faBolt,
    faRotateLeft,
    faCheck,
    faXmark
)

defineOptions({ layout: Layout })

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Settings', active: true },
            ],
        })
    )
})
</script>
