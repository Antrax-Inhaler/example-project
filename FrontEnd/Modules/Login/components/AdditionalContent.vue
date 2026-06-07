<script lang="ts">
import { defineComponent } from 'vue'
import AlbumsIcon from '#Icons/solid/albums-outline.svg'
import PersonIcon from '#Icons/solid/person-outline.svg'
import RibbonIcon from '#Icons/solid/ribbon-outline.svg'


export default defineComponent({
    setup ()
    {
        return {
          PersonIcon, RibbonIcon, AlbumsIcon
        }
    }

})
</script>

<template>
  <div class="wrapper">
    <div class="content-block row">
      <div class="d-flex align-items-center">
        <FAIcon :icon="PersonIcon" class="top-bar-icon text-success"/>
        <h6 class="fw-bold border-start ps-10 ms-10 mb-0">
          Free Registration
        </h6>
      </div>
      <p class="description">
        Registration is Free! No credit card needed. A lot of free content and tools available.
      </p>
    </div>

    <div class="content-block row">
      <div class="d-flex align-items-center">
        <FAIcon :icon="AlbumsIcon" class="top-bar-icon"/>
        <h6 class="fw-bold mb-0">
          Plenty of FREE content.
        </h6>
      </div>
      <p class="description">
        Free and low-cost full quality images, vectors, photos. Plus, we add new tools and content on regular basis.
        Join us and stay tuned!
      </p>
    </div>

    <div class="content-block row">
      <div class="d-flex align-items-center">
        <FAIcon :icon="RibbonIcon" class="top-bar-icon text-warning"/>
        <h6 class="fw-bold mb-0">
          Community of talent
        </h6>
      </div>
      <p class="description">
        Example-Project.net is all about community of designers, UX specialists and web developers. Join our growring community of talent! Welcome!
      </p>
    </div>
  </div>
</template>

<style lang="scss" scoped>
  .wrapper {
      padding: 50px 20px;

      .content-block {
          h6 {
              padding-left: 10px;
              margin-left: 10px;
              border-left: 1px solid #ddd;
          }

          .description {
              color: var(--bs-gray);
              font-size: 14px;
              margin-top: 15px;
              margin-bottom: 25px;
          }
      }
  }
</style>
