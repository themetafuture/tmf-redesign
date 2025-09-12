<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="py-20 bg-gray-50">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16">
      <div
        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 mb-4 text-purple-600 border-purple-200">
        Client Success Stories</div>
      <h2 class="text-4xl font-bold text-gray-900 mb-4">What Our Clients Say About Us</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">Don't just take our word for it. Here's what our clients have to say about working with us</p>
    </div>

    <div class="max-w-4xl mx-auto relative">
      <!-- Swiper container -->
      <div class="swiper testimonials-swiper">
        <div class="swiper-wrapper">

          <!-- Slide 1 - Sarah Johnson -->
          <div class="swiper-slide">
            <div class="rounded-lg bg-card text-card-foreground border-0 shadow-2xl overflow-hidden">
              <div class="p-0">
                <div class="grid md:grid-cols-2">
                  <div class="relative bg-gradient-to-br from-purple-600 to-blue-600 p-8 flex items-center justify-center">
                    <div class="text-center text-white">
                      <div class="w-24 h-24 mx-auto mb-6 rounded-full overflow-hidden border-4 border-white/20">
                        <img alt="Sarah Johnson" class="w-full h-full object-cover" src="/placeholder.svg?height=80&width=80">
                      </div>
                      <h3 class="text-xl font-bold mb-2">Sarah Johnson</h3>
                      <p class="text-purple-100 mb-1">Marketing Director</p>
                      <p class="text-purple-200 text-sm mb-4">TechStart Inc.</p>
                      <div
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 hover:bg-primary/80 bg-white/20 text-white border-white/30 mb-4">
                        SEO & Digital Marketing
                      </div>
                      <div class="text-2xl font-bold text-yellow-300">300% traffic increase</div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      class="lucide lucide-quote absolute top-4 right-4 h-12 w-12 text-white/20">
                      <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                      <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                    </svg>
                  </div>
                  <div class="p-8 bg-white">
                    <div class="flex items-center mb-6">
                      <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                          <path
                            d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                          </path>
                        </svg>
                      <?php endfor; ?>
                    </div>
                    <blockquote class="text-lg text-gray-700 leading-relaxed mb-8 italic">
                      "The Meta Future transformed our digital presence completely. Our website traffic increased by 300% and lead generation improved by 250% within just 3 months. Their SEO expertise is unmatched!"
                    </blockquote>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 2 - Michael Rodriguez -->
          <div class="swiper-slide">
            <div class="rounded-lg bg-card text-card-foreground border-0 shadow-2xl overflow-hidden">
              <div class="p-0">
                <div class="grid md:grid-cols-2">
                  <div class="relative bg-gradient-to-br from-purple-600 to-blue-600 p-8 flex items-center justify-center">
                    <div class="text-center text-white">
                      <div class="w-24 h-24 mx-auto mb-6 rounded-full overflow-hidden border-4 border-white/20">
                        <img alt="Michael Rodriguez" class="w-full h-full object-cover" src="/placeholder.svg?height=80&width=80">
                      </div>
                      <h3 class="text-xl font-bold mb-2">Michael Rodriguez</h3>
                      <p class="text-purple-100 mb-1">CEO</p>
                      <p class="text-purple-200 text-sm mb-4">E-Commerce Plus</p>
                      <div
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 hover:bg-primary/80 bg-white/20 text-white border-white/30 mb-4">
                        E-commerce Development
                      </div>
                      <div class="text-2xl font-bold text-yellow-300">200% conversion increase</div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      class="lucide lucide-quote absolute top-4 right-4 h-12 w-12 text-white/20">
                      <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                      <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                    </svg>
                  </div>
                  <div class="p-8 bg-white">
                    <div class="flex items-center mb-6">
                      <?php for ($i = 0; $i < 5; $i++): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                          <path
                            d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                          </path>
                        </svg>
                      <?php endfor; ?>
                    </div>
                    <blockquote class="text-lg text-gray-700 leading-relaxed mb-8 italic">
                      "Working with The Meta Future was a game-changer for our e-commerce business. They built us a stunning website that not only looks amazing but also converts visitors into customers at an incredible
                      rate."
                    </blockquote>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 3 - Emily Chen (Original) -->
          <div class="swiper-slide">
            <div class="rounded-lg bg-card text-card-foreground border-0 shadow-2xl overflow-hidden">
              <div class="p-0">
                <div class="grid md:grid-cols-2">
                  <div class="relative bg-gradient-to-br from-purple-600 to-blue-600 p-8 flex items-center justify-center">
                    <div class="text-center text-white">
                      <div class="w-24 h-24 mx-auto mb-6 rounded-full overflow-hidden border-4 border-white/20"><img alt="Emily Chen" class="w-full h-full object-cover" src="/placeholder.svg?height=80&amp;width=80">
                      </div>
                      <h3 class="text-xl font-bold mb-2">Emily Chen</h3>
                      <p class="text-purple-100 mb-1">Founder</p>
                      <p class="text-purple-200 text-sm mb-4">Creative Studio</p>
                      <div
                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 hover:bg-primary/80 bg-white/20 text-white border-white/30 mb-4">
                        Branding &amp; Web Design</div>
                      <div class="text-2xl font-bold text-yellow-300">150% client inquiries</div>
                    </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      class="lucide lucide-quote absolute top-4 right-4 h-12 w-12 text-white/20">
                      <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                      <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                    </svg>
                  </div>
                  <div class="p-8 bg-white">
                    <div class="flex items-center mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                        <path
                          d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                        </path>
                      </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                        <path
                          d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                        </path>
                      </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                        <path
                          d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                        </path>
                      </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                        <path
                          d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                        </path>
                      </svg><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-star h-5 w-5 text-yellow-400 fill-current">
                        <path
                          d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                        </path>
                      </svg></div>
                    <blockquote class="text-lg text-gray-700 leading-relaxed mb-8 italic">"The team's attention to detail and creative approach exceeded our expectations. Our new brand identity and website perfectly
                      capture
                      our vision and have helped us attract high-quality clients."</blockquote>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Custom Navigation (matching Next.js design) -->
      <div class="flex items-center justify-between mt-8 max-w-sm mx-auto absolute right-0 left-1/2 bottom-0 z-10 pl-8 lg:pl-0 pb-10 w-full">
        <div class="flex space-x-2">
          <!-- Custom pagination dots -->
          <div class="swiper-pagination-custom flex space-x-2"></div>
        </div>

        <div class="flex space-x-2">
          <button
            class="swiper-button-prev-custom inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input hover:bg-accent hover:text-accent-foreground h-10 w-10 rounded-full bg-transparent">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-chevron-left h-4 w-4">
              <path d="m15 18-6-6 6-6"></path>
            </svg>
          </button>
          <button
            class="swiper-button-next-custom inline-flex items-center justify-center whitespace-nowrap text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input hover:bg-accent hover:text-accent-foreground h-10 w-10 rounded-full bg-transparent">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-chevron-right h-4 w-4">
              <path d="m9 18 6-6-6-6"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Stats -->
  <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16 max-w-4xl mx-auto">
    <div class="text-center">
      <div class="text-3xl font-bold text-purple-600 mb-2">500+</div>
      <div class="text-gray-600">Happy Clients</div>
    </div>
    <div class="text-center">
      <div class="text-3xl font-bold text-blue-600 mb-2">98%</div>
      <div class="text-gray-600">Satisfaction Rate</div>
    </div>
    <div class="text-center">
      <div class="text-3xl font-bold text-green-600 mb-2">300%</div>
      <div class="text-gray-600">Average ROI</div>
    </div>
    <div class="text-center">
      <div class="text-3xl font-bold text-orange-600 mb-2">24/7</div>
      <div class="text-gray-600">Support</div>
    </div>
  </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  // Initialize Swiper
  document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.testimonials-swiper', {
      // Optional parameters
      loop: true,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      effect: 'fade',
      fadeEffect: {
        crossFade: true
      },

      // Custom navigation (using our custom buttons)
      navigation: {
        nextEl: '.swiper-button-next-custom',
        prevEl: '.swiper-button-prev-custom',
      },

      // Pause autoplay on hover
      on: {
        init: function () {
          // Create custom pagination dots
          createCustomPagination(this);

          this.el.addEventListener('mouseenter', () => {
            this.autoplay.stop();
          });
          this.el.addEventListener('mouseleave', () => {
            this.autoplay.start();
          });
        },
        slideChange: function () {
          updateCustomPagination(this);
        }
      }
    });

    // Create custom pagination dots
    function createCustomPagination(swiperInstance) {
      const paginationContainer = document.querySelector('.swiper-pagination-custom');
      if (!paginationContainer) return;

      paginationContainer.innerHTML = '';

      for (let i = 0; i < swiperInstance.slides.length; i++) {
        const dot = document.createElement('button');
        dot.className = 'w-3 h-3 rounded-full transition-all duration-300 ' +
          (i === 0 ? 'bg-gradient-to-r from-purple-600 to-blue-600' : 'bg-gray-300 hover:bg-gray-400');
        dot.addEventListener('click', () => {
          swiperInstance.slideToLoop(i);
        });
        paginationContainer.appendChild(dot);
      }
    }

    // Update pagination dots
    function updateCustomPagination(swiperInstance) {
      const dots = document.querySelectorAll('.swiper-pagination-custom button');
      dots.forEach((dot, index) => {
        dot.className = 'w-3 h-3 rounded-full transition-all duration-300 ' +
          (index === swiperInstance.realIndex ? 'bg-gradient-to-r from-purple-600 to-blue-600' : 'bg-gray-300 hover:bg-gray-400');
      });
    }
  });
</script>

<style>
  /* Custom Swiper styles */
  .testimonials-swiper {
    position: relative;
  }

  /* Hide default Swiper navigation and pagination */
  .testimonials-swiper .swiper-button-next,
  .testimonials-swiper .swiper-button-prev,
  .testimonials-swiper .swiper-pagination {
    display: none !important;
  }

  /* Custom navigation buttons styling (already styled with Tailwind classes) */
  .swiper-button-next-custom,
  .swiper-button-prev-custom {
    cursor: pointer;
  }

  .swiper-button-next-custom:disabled,
  .swiper-button-prev-custom:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }

  /* Custom pagination dots styling (already styled with Tailwind classes) */
  .swiper-pagination-custom button {
    cursor: pointer;
  }
</style>