<script lang="ts">
import { defineComponent } from 'vue'

export default defineComponent({})
</script>

<template>
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    2024 © Web graphics.net
                </div>
                <div class="col-md-6">
                    <div class="text-md-end footer-links d-none d-sm-block">
                        <router-link to="/admin">Contact us</router-link>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>

<style lang="scss" scoped>
@import "#SCSS/Admin/Settings";
@import "#ThemeAdmin/structure/footer";
</style>
