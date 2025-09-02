export default function suppressStripeAriaWarnings() {
    if (import.meta.env.DEV) {
        const blockedMessage = "Blocked aria-hidden on an element because its descendant retained focus"
        const originalWarn = console.warn
        console.warn = function (...args) {
            if (typeof args[0] === "string" && args[0].includes(blockedMessage)) {
                return
            }
            originalWarn.apply(console, args)
        }
    }
}
