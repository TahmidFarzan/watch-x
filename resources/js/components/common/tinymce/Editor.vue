<template>
    <div>
        <Editor v-if="pageReady && form"
            v-model="form[inputField]"
            :init="editorInit"
            :license-key="tinymceLicenceKey"
        />
    </div>
</template>

<script setup>
import { computed, inject } from 'vue'
import Editor from '@tinymce/tinymce-vue'

import 'tinymce/tinymce'
import 'tinymce/models/dom'
import 'tinymce/themes/silver'
import 'tinymce/icons/default'

import 'tinymce/plugins/lists'
import 'tinymce/plugins/link'
import 'tinymce/plugins/table'
import 'tinymce/plugins/code'
import 'tinymce/plugins/help'
import 'tinymce/plugins/wordcount'
import 'tinymce/plugins/preview'
import 'tinymce/plugins/fullscreen'
import 'tinymce/plugins/media'
import 'tinymce/plugins/charmap'
import 'tinymce/plugins/emoticons'
import 'tinymce/plugins/searchreplace'
import 'tinymce/plugins/autosave'
import 'tinymce/plugins/pagebreak'
import 'tinymce/plugins/importcss'
import 'tinymce/plugins/visualblocks'
import 'tinymce/plugins/visualchars'
import 'tinymce/plugins/codesample'
import 'tinymce/plugins/anchor'
import 'tinymce/plugins/advlist'

const {
    form,
    inputField,
    isSimple = true,
    textBoxHeight = 450,
} = defineProps({
    form: { type: Object, required: true },
    inputField: { type: String, required: true },
    isSimple: { type: Boolean, default: true },
    textBoxHeight: { type: Number, default: 450 },
})

const pageReady = inject('pageReady')

const tinymceLicenceKey = import.meta.env.VITE_TINY_MCE_TEXT_EDITOR_LICENSE_KEY || 'gpl'

const editorInit = computed(() => {
    const config = {
        base_url: '/vendor/tinymce',
        suffix: '.min',
        height: textBoxHeight,
        toolbar_sticky: false,
        menubar: false,
        automatic_uploads: false,
        relative_urls: false,
        remove_script_host: false,
        convert_urls: false,
        media_live_embeds: true,
        valid_elements: '*[*]',
        extended_valid_elements: '*[*]',
        entity_encoding: 'raw',
        content_css: false,
        plugins: [
            'lists link table code help wordcount preview fullscreen media charmap emoticons',
            'searchreplace autosave pagebreak importcss visualblocks visualchars codesample anchor advlist'
        ].join(' '),
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | table | code',
    }

    if (!isSimple) {
        config.menubar = 'file edit view insert format tools table help'
        config.toolbar =
            'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | ' +
            'alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | ' +
            'forecolor backcolor removeformat | pagebreak | charmap emoticons | ' +
            'fullscreen preview save print | media link anchor codesample | ltr rtl'
    }

    return config
})
</script>
