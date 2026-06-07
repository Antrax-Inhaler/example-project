<script lang="ts">
import { defineComponent } from 'vue'
import { staticUrl } from '#IoC/App'

export default defineComponent({
    props: {
        src: {
            type: String,
            required: true,
        }
    },

    setup ()
    {
        return {
            staticUrl
        }
    }
})

</script>

<template>
    <img :src="staticUrl(src)" v-bind="$attrs" >
</template>
