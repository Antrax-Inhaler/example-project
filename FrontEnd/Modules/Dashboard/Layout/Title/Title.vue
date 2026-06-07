<script lang="ts">
import { defineComponent } from 'vue'

export default defineComponent({

    props: {
        pageTitle: {
            type: String,
            default: ''
        },

        breadCumbs: {
            type: Array,
            default: () => []
        }
    },
})
</script>

<template>
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    {{ pageTitle }}
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li v-for="(items, i) in breadCumbs" :key="i" class="breadcrumb-item">
                            <a href="javascript: void(0);" class="txd-none">{{ items }}</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
<!-- end page title -->
</template>

<style lang="scss" scoped>
@import "#SCSS/Admin/Settings.scss";
@import "#ThemeAdmin/structure/page-head";
@import "#ThemeAdmin/components/breadcrumb";


.dashboard {
    overflow: hidden;
    height: 100%;
    width: 100%;
}

.txd-none{
    text-decoration:none;
}
</style>
