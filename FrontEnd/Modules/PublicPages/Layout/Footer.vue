<script lang="ts">
import { defineComponent, onMounted, ref } from 'vue'
import FacebookIcon from '#Icons/brands/facebook.svg'
import TwitterIcon from '#Icons/brands/twitter.svg'
import ArrowRightIcon from '#Icons/regular/arrow-right.svg'
import { app } from '#IoC/App'
import FooterWidget from './FooterWidget.vue'

export default defineComponent({

    components: {
		FooterWidget,
	},

    setup ()
    {
        const links = [
            {
                title: 'Home',
                url: '/'
            },

            {
                title: 'Pricing',
                url: '/pricing-and-plans'
            },

            {
                title: 'Contact us',
                url: '/contact'
            },

            {
                title: 'Terms and Conditions',
                url: '/terms-conditions'
            },

            {
                title: 'Privacy Policy',
                url: '/privacy-policy'
            },
        ]

        return {
              links, ArrowRightIcon, FacebookIcon, TwitterIcon,
              version: app.meta.version ?? 'dev'
          }
    },
})
</script>

<template>
  <footer class="footer_three footer">
    <div class="footer-top pt-50">
      <div class="container">
        <div class="row justify-content-between">
          <div class="col-lg-4 col-12">
            <div class="footer__info">
              <div class="mb-5">
                <a href="#" class="btn btn-info footer__btn">Create With Us</a>
              </div>
              <s-img class="footer__info--logo" src="pages/Web-Graphics-Black.svg" />
              <p>
                We're always in search for talented and
                motivated people. Don't be shy introduce
                yourself!
              </p>
              <div class="social-icons">
                <ul class="list-unstyled d-flex gap-items-1 justify-content-start">
                  <li>
                    <a
                      href="#"
                      class="waves-effect waves-circle btn btn-social-icon btn-circle btn-facebook"
                    >
                      <FAIcon
                        :icon="FacebookIcon"
                        fill="white"
                        height="23"
                      />
                    </a>
                  </li>
  
                  <li>
                    <a
                      href="#"
                      class="waves-effect waves-circle btn btn-social-icon btn-circle btn-twitter"
                    >
                      <FAIcon
                        :icon="TwitterIcon"
                        fill="white"
                        height="23"
                      />
                    </a>
                  </li>
                </ul>
              </div>

            </div>
          </div>
          <div class="col-lg-2 col-12">
            <footer-widget title="Useful Links">
              <ul class="list list-unstyled mb-30 footer__list-menu">
                <li>
                  <a href="#">Create With Us!</a>
                </li>
                <li>
                  <a href="#">Privacy policy</a>
                </li>
                <li>
                  <a href="#">Terms of Service</a>
                </li>
                <li>
                  <a href="#">News</a>
                </li>
                <li>
                  <a href="#">FAQ</a>
                </li>
              </ul>
            </footer-widget>
          </div>

          <div class="col-lg-2 col-12">
            <footer-widget title="Our Company">
              <ul class="list list-unstyled mb-30 footer__list-menu">
                <li>
                  <a href="#">About Us</a>
                </li>
                <li>
                  <a href="#">Creators</a>
                </li>
                <li>
                  <a href="#">Licenses</a>
                </li>
              </ul>
            </footer-widget>
          </div>

          <div class="col-12 col-lg-2">
            <footer-widget title="Get Contact">
              <ul class="list list-unstyled mb-30 footer__list-menu">
                <li>
                  <a href="#">Phone:( 406) 555-0120</a>
                </li>
                <li>
                  <a href="#">E- mail: info@example-project.net</a>
                </li>
              </ul>
            </footer-widget>
          </div>

          <div class="col-lg-3 col-12"></div>
        </div>
      </div>
    </div>
    <!-- <div class="by-1 bg-dark3 py-10 border-dark">
      <div class="container">
        <div class="text-center footer-links">
          <router-link v-for="(link, i) in links" :key="i" :to="link.url" class="btn btn-link">
            <FAIcon
              class="me-5"
              :icon="ArrowRightIcon"
              fill="white"
              height="13"
            />
            {{ link.title }}
          </router-link>
        </div>
      </div>
    </div> -->
    <div class="footer-bottom border-dark">
      <div class="container">
        <div class="row align-items-center justify-content-between">

          <div class="col-md-6 mt-md-0 mt-20 d-flex justify-content-start footer__content">
            <span class="text-white">Copyright © Web-Graphics</span> 
            <span class="mx-3 text-white">All Rights Reserved.</span>
            &nbsp;
            <client-only>
              <span class="text-white smaller">Version: {{ version }}</span>
            </client-only>
          </div>

          <div class="col-md-6  col-12 text-md-start text-center d-flex justify-content-end footer__links">
            <a class="footer__links--item" href="#">Terms of service</a>
            <a class="footer__links--item" href="#">Privacy policy</a>
            <a class="footer__links--item" href="#">Subscription</a>
            <a class="footer__links--item" href="#">Login & Register</a>
          </div>

          
        </div>
      </div>
    </div>
  </footer>
</template>

<style lang="scss" scoped>

a.btn.btn-link:before {
	display: none !important;
	font-size: 1rem;
}

.list-unstyled  {
  gap: 10px !important;
}

svg.fa-icon {
    vertical-align: baseline !important;
}
</style>
