<template>
    <section class="error-404 d-flex position-relative flex-column align-items-center justify-content-center">
        <span class="d-flex align-items-center">
            <h1 class="display-1 mb-0 me-3 pe-3">404</h1>
            <h1 class="display-6 black-60 mb-0">Page Not Found</h1>
        </span>

        <router-link to="/" class="text-primary text-decoration-none">
            Home
        </router-link>
    </section>
</template>

<style lang="scss" scoped>
    .error-404 {
        height: calc(100vh - 50px);

        .display-1 {
            border-right: 1px solid #000;
        }
    }

    .black-60 {
        color: rgba(#000, 0.6);
    }
</style>
