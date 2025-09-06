import './bootstrap'

import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { InertiaProgress } from '@inertiajs/progress'
import { route } from 'ziggy-js'
import { createBootstrap } from 'bootstrap-vue-next'
// import suppressStripeAriaWarnings from './plugins/suppressStripeAriaWarnings'

import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css'

// suppressStripeAriaWarnings()

createInertiaApp({
    resolve: async (name) => {
        const pages = import.meta.glob('./pages/**/*.vue')
        const importPage = pages[`./pages/${name}.vue`]
        if (!importPage) throw new Error(`Unknown page ${name}`)

        const module = await importPage()
        const page = module.default
        page.layout ??= (page) => page
        return page
    },

    //version: () => `v${Date.now()}`,

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })

        app.use(plugin)
        app.use(createBootstrap())

        app.config.globalProperties.route = (name, params = {}, absolute = true) =>
            route(name, params, absolute, window.Ziggy)

        app.mount(el)
    },
})

InertiaProgress.init({
    color: '#0d6efd',
    showSpinner: false,
})
