<script lang="ts">
import { defineComponent } from 'vue'
import SpinnerIcon from '#Icons/light/spinner.svg'

export default defineComponent({

    props: {
        height: {
            type: String,
            default: '20px',
        },

        width: {
            type: String,
            default: undefined, //height will be used as a default
        },

        stroke: {
            type: String,
            default: '#98a6ad'
        },

        fill: {
            type: String,
            default: '#98a6ad'
        },
    },

    setup () {
        return {
            SpinnerIcon
        }
    }
})

</script>

<template>
    <FAIcon
        class="rotating"
        :icon="SpinnerIcon"
        :fill="fill"
        :stroke="stroke"
        :height="height"
        :width="width"
    />
</template>

<style lang="scss" scoped>
.rotating {
    animation-name: rotating;
    animation-duration: 2500ms;
    animation-iteration-count: infinite;
}

.footer-message {
    padding-right: 2%;
}

@keyframes rotating {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>
