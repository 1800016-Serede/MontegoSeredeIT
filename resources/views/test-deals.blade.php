@extends('layout.mainlayout')

@section('content')

<!-- Test Deals Section - Carousel Version -->
<section class="deals-section">
    <div class="container">
        <div class="advertisement">
            <div class="ad-container">
              <div class="ad-label">Advertisement</div>
            </div>
            <h2 class="deals-title ubuntu">Only now deals up to 60%!</h2>
        </div>
    </div>

    <div class="deals-carousel-wrapper" style="position: relative; background: #f8f9fa; padding: 40px 20px; margin: 0; display: flex; align-items: center; justify-content: center; height: 350px;">
        <ul class="deals-carousel" style="display: flex; list-style: none; margin: 0; padding: 0; transition: transform 0.6s ease-in-out; overflow: hidden; max-width: 1200px; margin: 0 auto; width: 100%; height: 350px;">
            <!-- Slide 1 with 4 cards -->
            <li class="deals-carousel-slide" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 20px; width: 100%; flex-shrink: 0; min-width: 100%; list-style: none;">
                <!-- Test Deal 1 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; display: flex; flex-direction: column; justify-content: flex-end; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 1" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Entebbe" alt="Entebbe" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: relative; z-index: 3; padding: 20px; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">UGANDA</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Entebbe</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">383</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 2 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 2" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Mumbai" alt="Mumbai" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">INDIA</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Mumbai</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">334</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 3 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 3" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Zanzibar" alt="Zanzibar" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">TANZANIA</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Zanzibar</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">244</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 4 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 4" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Paris" alt="Paris" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">FRANCE</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Paris</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">425</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>
            </li>

            <!-- Slide 2 with 4 more cards -->
            <li class="deals-carousel-slide">
                <!-- Test Deal 5 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 5" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Barcelona" alt="Barcelona" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">SPAIN</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Barcelona</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">389</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 6 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 6" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=London" alt="London" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">UK</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">London</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">456</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 7 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 7" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Tokyo" alt="Tokyo" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">JAPAN</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Tokyo</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">523</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>

                <!-- Test Deal 8 -->
                <div class="deal-card" style="position: relative; height: 310px; width: 100%; overflow: hidden; background: #222; border-radius: 10px; color: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                  <a href="#" title="Test Deal 8" style="position: absolute; top: 0; left: 0; height: 100%; width: 100%; z-index: 3; text-decoration: none; color: inherit;">
                    <img src="https://via.placeholder.com/400x300?text=Dubai" alt="Dubai" class="deal-image" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
                    <span class="deal-overlay" style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); z-index: 2;"></span>
                    <div class="deal-content" style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; z-index: 3; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.5);">
                      <div class="deal-country" style="font-size: 11px; font-weight: bold; letter-spacing: 1px; color: #fff; opacity: 0.9; margin-bottom: 5px; text-transform: uppercase;">UAE</div>
                      <div class="deal-from ubuntu" style="font-size: 13px; color: #fff; opacity: 0.85; margin-bottom: 8px;">from: Nairobi (NBO)</div>
                      <div class="deal-destination" style="font-size: 28px; font-weight: bold; color: #fff; line-height: 1.2; margin-bottom: 12px;">Dubai</div>
                      <div class="deal-price ubuntu" style="font-size: 14px; font-weight: bold; display: flex; align-items: baseline; gap: 5px;">
                        <span class="deal-price-label" style="font-size: 12px; opacity: 0.9;">from</span>
                        <span class="deal-price-amount" style="font-size: 24px; font-weight: bold;">267</span>
                        <span class="deal-price-currency" style="font-size: 12px;">USD</span>
                      </div>
                    </div>
                  </a>
                </div>
            </li>
        </ul>
        <div class="carousel-nav-buttons">
            <button class="carousel-nav-button prev" onclick="moveDealCarousel(-1)">❮</button>
            <button class="carousel-nav-button next" onclick="moveDealCarousel(1)">❯</button>
        </div>
    </div>

    <div class="container">
        <div class="horizontal-divider"></div>
    </div>
</section>

<script>
// ========================================
// Deals Carousel Navigation
// ========================================
let dealCarouselCurrentSlide = 0;
const dealCarouselSlides = document.querySelectorAll('.deals-carousel-slide');
const totalSlides = dealCarouselSlides.length;

function updateDealCarouselPosition() {
    const carousel = document.querySelector('.deals-carousel');
    if (carousel) {
        const slideWidth = 100; // Each slide is 100% width
        const offset = -(dealCarouselCurrentSlide * slideWidth);
        carousel.style.transform = `translateX(${offset}%)`;
    }
    
    // Update button states
    updateCarouselButtons();
}

function updateCarouselButtons() {
    const prevBtn = document.querySelector('.carousel-nav-button.prev');
    const nextBtn = document.querySelector('.carousel-nav-button.next');
    
    if (prevBtn) prevBtn.disabled = dealCarouselCurrentSlide === 0;
    if (nextBtn) nextBtn.disabled = dealCarouselCurrentSlide === totalSlides - 1;
}

window.moveDealCarousel = function(direction) {
    if (totalSlides <= 1) return; // Only one slide or no slides
    
    const newSlide = dealCarouselCurrentSlide + direction;
    
    if (newSlide >= 0 && newSlide < totalSlides) {
        dealCarouselCurrentSlide = newSlide;
        updateDealCarouselPosition();
    }
};

// Initialize carousel on page load
document.addEventListener('DOMContentLoaded', function() {
    if (totalSlides > 0) {
        updateDealCarouselPosition();
    }
});
</script>

@endsection
