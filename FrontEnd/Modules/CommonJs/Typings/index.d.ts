import Vue from 'vue'

declare module '*.vue' {
    import { defineComponent } from 'vue'

    const Component: ReturnType<typeof defineComponent>
    export default Component
}

declare module '*.svg' {
    import type { DefineComponent } from 'vue'

    const component: DefineComponent
    export default component
}

declare module 'vue/types/vue' {
    // Global properties can be declared
    // on the `VueConstructor` interface
    interface VueConstructor {
        $myGlobal: string
    }
}

// ComponentOptions is declared in types/options.d.ts
declare module 'vue/types/options' {
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    interface ComponentOptions<V extends Vue> {
        myOption?: string
    }
}
