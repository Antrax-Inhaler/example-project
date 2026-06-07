<script lang="ts" setup>
    import 'vue3-carousel/carousel.css'
    import { Carousel, Slide } from 'vue3-carousel'

    const slider = [
        {
            user: {
                username: '@username',
                photo: 'pages/home/default.jpg'
            },
            imageUrl: 'pages/home/sliders/slider-1.jpeg'
        },
        {
            user: {
                username: '@username',
                photo: 'pages/home/default.jpg'
            },
            imageUrl: 'pages/home/sliders/slider-3.jpeg'
        },
        {
            user: {
                username: '@username',
                photo: 'pages/home/default.jpg'
            },
            imageUrl: 'pages/home/sliders/slider-4.jpeg'
        },
        {
            user: {
                username: '@username',
                photo: 'pages/home/default.jpg'
            },
            imageUrl: 'pages/home/sliders/slider-5.jpeg'
        },
        {
            user: {
                username: '@username',
                photo: 'pages/home/default.jpg'
            },
            imageUrl: 'pages/home/sliders/slider-2.jpeg'
        }
    ]

    const carouselConfig = {
        height: 500,
        itemsToShow: 5,
        autoplay: 4000,
        wrapAround: true,
        pauseAutoplayOnHover: true,
        breakpoints: {
            // 300px and up
            0: {
                itemsToShow: 1,
                snapAlign: 'center',
            },
            // 400px and up
            400: {
                itemsToShow: 2,
                snapAlign: 'center',
            },
            // 500px and up
            500: {
                itemsToShow: 3,
                snapAlign: 'center',
            },

            900: {
                itemsToShow: 5,
                snapAlign: 'center',
            },
        }
    }

</script>

<template>
  <div class="home__slider">
    <div class="container-lg">
      <Carousel v-bind="carouselConfig">
        <Slide v-for="(item, i) in slider" :key="`slider-${i}`">
          <div class="home__slider--item">
            <s-img :src="item.imageUrl" />
            <div class="home__slider--item__info">
              <div class="home__slider--item__info--user">
                <s-img :src="item.user.photo" />
                <h6>{{ item.user.username }}</h6>
              </div>
              <svg
                xmlns="http://www.w3.org/2000/svg" width="30"
                height="30" viewBox="0 0 18 19"
                fill="none"
              >
                <g clip-path="url(#clip0_5_1680)">
                  <path d="M14.25 7.38443H11.25V2.88123H6.75V7.38443H3.75L9 12.6382L14.25 7.38443ZM8.25 8.88549V4.38229H9.75V8.88549H10.6275L9 10.5142L7.3725 8.88549H8.25ZM3.75 14.1392H14.25V15.6403H3.75V14.1392Z" fill="white"/>
                </g>
                <defs>
                  <clipPath id="clip0_5_1680">
                    <rect width="18" height="18.0128" fill="white" transform="translate(0 0.629639)"/>
                  </clipPath>
                </defs>
              </svg>
            </div>
          </div>
        </Slide>
      </Carousel>
    </div>
  </div>
</template>
