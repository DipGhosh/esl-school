
<template>
  <div class="wrapper">
    <!-- Include Header Component -->
    <Header></Header>

    <!-- Main Content Section -->
<section class="banner membership-banner">
  <div class="banner-content">
    <div class="container">
      <div class="row">
        <div class="col-md-7">
          <h1>Become a Member</h1>
          <p>Unlock Exclusive Benefits & Premium Content</p>
          <!-- <a href="#" class="btn btn-primary">View Plans <img src="../images/btn-arw.png" alt=""></a> -->
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section membership-level">
  <div class="container">
    <div class="row">
      <div class="col-12 title text-center">
        <h2>Pick the credit pack that works best for you!</h2>
        <p>Buy tokens once and use them to book any class you like - whenever it works for you. Whether it's a general or reduced group, or private class, your tokens give you full control to mix, match, and learn at your own pace. No rigid schedules. Just language learning, your way.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="membership-box">
          <div class="member-heads">
            <h4>Monthly Membership</h4>
            <h3><sup>$</sup>47</h3>
            <h4>Every Month</h4>
            <p>Pay monthly to accommodate your budget.</p>
          </div>
          <div class="member-bodys">
            <ul>
              <li>Lorem ipsum dolor sit amet</li>
              <li>Consectetur adipiscing elit sed do eiusmod</li>
              <li>Tempor incididunt ut labore et dolore magna aliqua</li>
              <li>Enim ad minim veniam</li>
              <li>Quis nostrud exercitation ullamco laboris</li>
              <li>Duis aute irure dolor in reprehenderit</li>
            </ul>
          </div>
          <a href="#" class="btn btn-primary">Select</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="membership-box">
          <div class="member-heads">
            <h4>6 Month Membership</h4>
            <h3><sup>$</sup>235</h3>
            <h4>Every 6 Month</h4>
            <p>Save over 15% in the 6 month plan</p>
          </div>
          <div class="member-bodys">
            <ul>
              <li>Lorem ipsum dolor sit amet</li>
              <li>Consectetur adipiscing elit sed do eiusmod</li>
              <li>Tempor incididunt ut labore et dolore magna aliqua</li>
              <li>Enim ad minim veniam</li>
              <li>Quis nostrud exercitation ullamco laboris</li>
              <li>Duis aute irure dolor in reprehenderit</li>
            </ul>
          </div>
          <a href="#" class="btn btn-primary">Select</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-6 col-xs-12">
        <div class="membership-box">
          <div class="member-heads">
            <h4>Annual Membership</h4>
            <h3><sup>$</sup>450</h3>
            <h4>Every Year</h4>
            <p>Save over 20% on the annual plan</p>
          </div>
          <div class="member-bodys">
            <ul>
              <li>Lorem ipsum dolor sit amet</li>
              <li>Consectetur adipiscing elit sed do eiusmod</li>
              <li>Tempor incididunt ut labore et dolore magna aliqua</li>
              <li>Enim ad minim veniam</li>
              <li>Quis nostrud exercitation ullamco laboris</li>
              <li>Duis aute irure dolor in reprehenderit</li>
            </ul>
          </div>
          <a href="#" class="btn btn-primary">Select</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section flexible-sec membership-flexable">
  <div class="container">
    <div class="row">
      <div class="col-12 title">
        <h2>Flexible Learning with Tokens</h2>
        <p>Buy tokens once and use them to book any class you like — whenever it works for you. Whether it's a general or reduced group, or private class, your tokens give you full control to mix, match, and learn at your own pace. No rigid schedules. Just language learning, your way.</p>
      </div>
    </div>
    <div class="row row-cols-2 row-cols-lg-3 row-cols-xl-5 g-2 g-lg-3">
      <div class="col">
        <div class="flexible-box">
          <div class="label">Package 1</div>
          <h3><img src="../images/token-icon.png" alt=""> 4 Tokens</h3>
          <h5><strong>28 USD</strong></h5>
          <h6>(VAT included)</h6>
        </div>
      </div>
      <div class="col">
        <div class="flexible-box">
          <div class="label">Package 2</div>
          <h3><img src="../images/token-icon.png" alt=""> 8 Tokens</h3>
          <h5><strong>50 USD</strong></h5>
          <h6>(VAT included) - 10% discount</h6>
        </div>
      </div>
      <div class="col">
        <div class="flexible-box">
          <div class="label">Package 3</div>
          <h3><img src="../images/token-icon.png" alt=""> 12 Tokens</h3>
          <h5>unlimited Conversation club for a month! (LIMITED OFFER) <strong>70 USD</strong></h5>
          <h6>15% discount + <strong>FREE English Club!</strong></h6>
        </div>
      </div>
      <div class="col">
        <div class="flexible-box">
          <div class="label">Package 4</div>
          <h3><img src="../images/token-icon.png" alt=""> 16 Tokens</h3>
          <h5>unlimited Conversation club for a month! (LIMITED OFFER) <strong>90 USD (VAT included)</strong></h5>
          <h6>20% discount + <strong>FREE English Club!</strong></h6>
        </div>
      </div>
      <div class="col">
        <div class="flexible-box">
          <div class="label">Conversation club</div>
          <h3>Unlimited Monthly pass</h3>
          <h5>(8-10 sessions a month) <strong>20 USD a month</strong></h5>
          <h6>(VAT included)</h6>
        </div>
      </div>
    </div>
  </div>
</section>

 <!-- Include Footer Component -->
  <Footer></Footer> 
  </div>
</template>

<script>
// Import Header and Footer components
import Header from './Header.vue';
import Footer from './Footer.vue';

export default {
  name: 'Membership',
  components: {
    Header,
    Footer
  },
  mounted() {
    // Initialize OwlCarousel or any other JS functionality here
    this.initializeCarousel();
  },
  methods: {
    initializeCarousel() {
      $('#banner-slider').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: true,
        touchDrag: true,
        mouseDrag: true,
        navText: ["<i class='ri-arrow-left-line'></i>", "<i class='ri-arrow-right-line'></i>"],
        responsive: {
          0: { items: 1 },
          768: { items: 1 },
          992: { items: 2 }
        }
      });
    }
  }
};
</script>

<style scoped>
/* Add custom styles for your homepage here */
</style>
