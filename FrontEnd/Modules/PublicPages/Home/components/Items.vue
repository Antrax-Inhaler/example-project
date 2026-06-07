<script lang="ts" setup>
   const photos = [
        {
            title: 'Stock Photos',
            image: 'pages/home/items/item-1.jpeg',
            span: 4,
        },
        {
            title: 'Mock-Ups',
            image: 'pages/home/items/item-2.jpeg',
            span: 5,
        },
        {
            title: 'Graphics',
            image: 'pages/home/items/item-3.jpeg',
            span: 4,
        },
        {
            title: 'Printables',
            image: 'pages/home/items/item-4.jpeg',
            span: 5,
        },
        {
            title: 'Fonts',
            image: 'pages/home/items/item-5.jpeg',
            span: 5,
        },
        {
            title: 'Music',
            image: 'pages/home/items/item-6.jpeg',
            span: 4,
        },
        {
            title: 'Web Templates',
            image: 'pages/home/items/item-7.jpeg',
            span: 5,
        },
        {
            title: 'Icons & Logos',
            image: 'pages/home/items/item-8.png',
            span: 4,
        },
    ]
</script>

<template>
  <div class="home__items">
    <div class="container">
        <h2 class="home__title text-center">Need more than photos? We’ve got you covered!</h2>
        <div class="grid-container">
          <div v-for="(photo, i) in photos" :key="`photo-${i}`" class="grid-item" :style="`grid-row: span ${photo.span}`">
            <h4>{{ photo.title }}</h4>
            <s-img :src="photo.image" alt="Stock Photos" />
          </div>
        </div>
    </div>
  </div>
</template>
