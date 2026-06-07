<script lang="ts">
/* eslint-disable */

import { Component, defineComponent, PropType } from 'vue'

export default defineComponent({
    name: 'FAIcon',

    inheritAttrs: false,

    props: {
        icon: {
            type: Object as PropType<Component>,
            required: true,
        },

        height: {
            type: String,
            default: '20px',
        },

        width: {
            type: String,
            default: undefined, //height will be used as a default
        },

        class: {
          type: String,
          default: null,
        },

        stroke: {
            type: String,
            default: '#98a6ad'
        },

        fill: {
            type: String,
            default: '#98a6ad'
        },

        title: {
            type: String,
            default: ''
        }
    },
})
</script>

<template>
    <div
        class="fa-icon-wrapper"
        :class="class"
        v-bind="$attrs"
        :style="{ height, width: width ?? height }"
        :title="title"
    >
        <Component
            :is="icon"
            :style="{ height, width: width ?? height, fill, stroke }"
            class="fa-icon"
            :height="height"
            :width="width ?? height"
        />
    </div>
</template>


<style scoped>
.fa-icon-wrapper {
    display: inline-block;
}
</style>
