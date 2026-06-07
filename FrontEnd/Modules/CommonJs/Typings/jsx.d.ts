import { VNode } from 'vue'

declare global {
    namespace JSX {
        type Element = VNode
       // interface ElementClass extends Vue {}
        interface ElementAttributesProperty {
            $props: Record<string, unknown>
        }
        interface IntrinsicElements {
            [elemName: string]: any
        }
    }
}
