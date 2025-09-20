<template>
    <Editor v-if="pageReady && form" v-model="form[inputField]" :init="editorInit" :license-key="tinymceLicenceKey" />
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

const props = defineProps({
    form: { type: Object, required: true },
    inputField: { type: String, required: true },
    errorField: { type: String, default: '' },
    isSimple: { type: Boolean, default: true },
    textBoxHeight: { type: Number, default: 450 },
})

const pageReady = inject('pageReady')

const tinymceLicenceKey =
    import.meta.env.VITE_TINY_MCE_TEXT_EDITOR_LICENSE_KEY || 'gpl'

const baseConfig = {
    base_url: '/vendor/tinymce',
    suffix: '.min',
    height: props.textBoxHeight,
    toolbar_sticky: false,
}

const simpleConfig = {
    ...baseConfig,
    menubar: false,
    plugins: 'lists link table code help wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | table | code',
}

const fullConfig = {
    ...baseConfig,
    menubar: 'file edit view insert format tools table help',
    plugins:
        'preview importcss searchreplace autolink autosave save directionality code ' +
        'visualblocks visualchars fullscreen link media codesample table charmap pagebreak ' +
        'nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
    toolbar:
        'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | ' +
        'alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | ' +
        'forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen preview ' +
        'save print | media link anchor codesample | ltr rtl',
    quickbars_insert_toolbar: '',
    block_unsupported_drop: true,
    image_title: true,
    image_advtab: true,
    image_caption: true,
    image_lazy_loading: true,
    image_dimensions: true,
    relative_urls: false,
    remove_script_host: false,
    convert_urls: false,
    media_live_embeds: true,
    valid_elements: '*[*]',
    extended_valid_elements: '*[*]',
    entity_encoding: 'raw',
    content_css: false,
}

const editorInit = computed(() => (props.isSimple ? simpleConfig : fullConfig))
</script>
