@extends('FrontEnd.layout.headfoot')
@section('content')

@php
    $userLevel = auth()->user()->level ?? null;
@endphp

<div class="instagram-reels-creator">
  <div class="container">
    <div class="cards-wrapper">
      <!-- Card 1 - Mobile Style -->
      <div class="card mobile-card">


        <div class="card-content">
          <div class="image-container">
            <img src="https://images.pexels.com/photos/32471377/pexels-photo-32471377.jpeg?auto=compress&cs=tinysrgb&h=650&w=940" alt="Green meadow with flowers and stream" class="background-image">
          </div>

          <div class="text-overlay">
            <h2 class="main-title">WELCOME</h2>
            <h3 class="subtitle">Sistem Aset Desa</h3>
            <p class="description">Kelola aset desa dengan efisien dan mudah diakses.</p>
          </div>

          <button class="generate-btn" onclick="window.location.href='/aset'">Lihat Asset Desa</button>
        </div>
      </div>
      @if(in_array($userLevel, [1,2,5]))
      <!-- Card 2 - ASET DESA Statistics -->
      <div class="card aset-desa-card">
        <div class="card-header">
          <div class="status-indicator"></div>
          <span class="header-text">ASET DESA Statistics</span>
        </div>

        <div class="card-content">
          <div class="stats-container">
            <div class="stats-header">
              <h2 class="main-title">ASET DESA</h2>
              <p class="description">Village Assets Management System</p>
            </div>

            <div id="stats-chart" style="height: 200px; width: 100%;"></div>

           <div class="progress-section">
  <h3 class="progress-title">Asset Utilization Rate</h3>
  <div class="progress-bar">
    <div class="progress-fill" style="width: 0%"></div>
  </div>
  <div class="progress-text">{{ $utilizationRate }}% of assets actively utilized</div>
</div>


            <div class="stats-footer">
              <div class="trend-indicator positive">
                <span class="trend-icon">↑</span>
               <span class="trend-text">
  {{ $growthRate >= 0 ? $growthRate : abs($growthRate) }}% {{ $growthRate >= 0 ? 'growth' : 'decline' }} this month
</span>

              </div>
              <button class="view-details-btn" onclick="window.location.href='/aset'">Lihat Asset Desa</button>
            </div>
          </div>
        </div>
      </div>
                @endif
    </div>
  </div>
</div>

<style>
.instagram-reels-creator {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
  min-height: calc(100vh - 200px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
}

.instagram-reels-creator .container {
  max-width: 1000px;
  width: 100%;
  margin: 0 auto;
}

.instagram-reels-creator .cards-wrapper {
  display: flex;
  gap: 40px;
  justify-content: center;
  align-items: center;
  flex-wrap: wrap;
}

.instagram-reels-creator .card {
  border-radius: 25px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.instagram-reels-creator .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
}

/* Mobile Card Styles */
.instagram-reels-creator .mobile-card {
  width: 380px;
  height: 550px;
  background: rgba(255, 255, 255, 0.9);
  position: relative;
}

.instagram-reels-creator .mobile-card .card-header {
  padding: 15px 25px 10px;
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.95);
}

.instagram-reels-creator .mobile-card .card-content {
  position: relative;
  height: calc(100% - 60px);
  display: flex;
  flex-direction: column;
}

.instagram-reels-creator .mobile-card .image-container {
  flex: 1;
  position: relative;
  overflow: hidden;
}

.instagram-reels-creator .mobile-card .background-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.instagram-reels-creator .mobile-card .text-overlay {
  position: absolute;
  top: 25px;
  left: 25px;
  right: 25px;
  z-index: 2;
}

.instagram-reels-creator .mobile-card .generate-btn {
  position: absolute;
  bottom: 5%;
  z-index: 2;
}

/* ASET DESA Card Styles */
.instagram-reels-creator .aset-desa-card {
  width: 500px;
  background: white;
  display: flex;
  flex-direction: column;
  height: auto;
}

.instagram-reels-creator .aset-desa-card .card-header {
  padding: 15px 25px;
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(0, 0, 0, 0.05);
}

.instagram-reels-creator .aset-desa-card .card-content {
  flex: 1;
  padding: 25px;
  display: flex;
  flex-direction: column;
}

.instagram-reels-creator .aset-desa-card .stats-container {
  flex: 1;
  display: flex;
  flex-direction: column;
  color: rgb(37, 63, 134);
}

.instagram-reels-creator .aset-desa-card .stats-header {
  margin-bottom: 25px;
  text-align: center;
}

.instagram-reels-creator .aset-desa-card .stats-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 30px;
}

.instagram-reels-creator .aset-desa-card .stat-item {
  background: rgba(0, 0, 0, 0.05);
  border-radius: 15px;
  padding: 20px 15px;
  text-align: center;
  backdrop-filter: blur(5px);
  border: 1px solid rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease, background 0.3s ease;
}

.instagram-reels-creator .aset-desa-card .stat-item:hover {
  transform: translateY(-3px);
  background: rgba(0, 0, 0, 0.1);
}

.instagram-reels-creator .aset-desa-card .stat-value {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 8px;
}

.instagram-reels-creator .aset-desa-card .stat-label {
  font-size: 14px;
  opacity: 0.9;
}

.instagram-reels-creator .aset-desa-card .progress-section {
  margin-bottom: 25px;
}

.instagram-reels-creator .aset-desa-card .progress-title {
    color: #313549;
  font-size: 18px;
  margin-bottom: 12px;
  font-weight: 600;
}

.instagram-reels-creator .aset-desa-card .progress-bar {
  height: 10px;
  background: rgba(0, 0, 0, 0.1);
  border-radius: 5px;
  overflow: hidden;
  margin-bottom: 10px;
}

.instagram-reels-creator .aset-desa-card .progress-fill {
  height: 100%;
  background: linear-gradient(90deg, #4ade80, #22c55e);
  border-radius: 5px;
  transition: width 1.5s ease;
}

.instagram-reels-creator .aset-desa-card .progress-text {
  font-size: 14px;
  opacity: 0.9;
}

.instagram-reels-creator .aset-desa-card .stats-footer {
  margin-top: auto;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.instagram-reels-creator .aset-desa-card .trend-indicator {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px;
  border-radius: 10px;
  background: rgba(0, 0, 0, 0.05);
}

.instagram-reels-creator .aset-desa-card .trend-indicator.positive {
  color: #4ade80;
}

.instagram-reels-creator .aset-desa-card .trend-icon {
  font-weight: bold;
  font-size: 16px;
}

.instagram-reels-creator .aset-desa-card .trend-text {
  font-size: 14px;
}

.instagram-reels-creator .aset-desa-card .view-details-btn {
  background: rgba(255, 255, 255, 0.9);
  border: none;
  border-radius: 25px;
  padding: 16px 30px;
  font-size: 16px;
  font-weight: 600;
  color: #667eea;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  width: 100%;
}

.instagram-reels-creator .aset-desa-card .view-details-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  background: white;
}

.instagram-reels-creator .aset-desa-card .view-details-btn:active {
  transform: translateY(0);
}

/* Common Header Styles */
.instagram-reels-creator .status-indicator {
  width: 8px;
  height: 8px;
  background: #4ade80;
  border-radius: 50%;
  flex-shrink: 0;
}

.instagram-reels-creator .header-text {
  font-size: 12px;
  color: #666;
  font-weight: 500;
}

/* ASET DESA specific header text color */
.instagram-reels-creator .aset-desa-card .header-text {
  color: #666;
}

/* Common Text Styles */
.instagram-reels-creator .main-title {
  font-size: 36px;
  font-weight: 700;
  color: #313549;
  line-height: 1.1;
  margin-bottom: 5px;
}

.instagram-reels-creator .subtitle {
  font-size: 28px;
  font-weight: 400;
  font-style: italic;
  color: #ffffff;
  line-height: 1.2;
  margin-bottom: 15px;
}

.instagram-reels-creator .description {
  font-size: 15px;
  color: #f8f8f8;
  line-height: 1.4;
  margin-bottom: 20px;
}

/* ASET DESA specific text colors */
.instagram-reels-creator .aset-desa-card .main-title,
.instagram-reels-creator .aset-desa-card .subtitle,
.instagram-reels-creator .aset-desa-card .description {
  color: #313549;
}

/* Button Styles */
.instagram-reels-creator .generate-btn {
  background: linear-gradient(135deg, #6F8EEB 0%, #77B6DF 100%);
  border: none;
  border-radius: 25px;
  padding: 16px 30px;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(136, 216, 163, 0.3);
  width: 100%;
}

.instagram-reels-creator .generate-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(136, 216, 163, 0.4);
}

.instagram-reels-creator .generate-btn:active {
  transform: translateY(0);
}

/* Responsive Design */
@media (max-width: 1200px) {
  .instagram-reels-creator .container {
    max-width: 1000px;
  }

  .instagram-reels-creator .mobile-card {
    width: 340px;
  }

  .instagram-reels-creator .aset-desa-card {
    width: 450px;
  }
}

@media (max-width: 992px) {
  .instagram-reels-creator .container {
    max-width: 800px;
  }

  .instagram-reels-creator .mobile-card {
    width: 320px;
  }

  .instagram-reels-creator .aset-desa-card {
    width: 420px;
  }
}

@media (max-width: 768px) {
  .instagram-reels-creator {
    min-height: auto;
    padding: 15px;
  }

  .instagram-reels-creator .cards-wrapper {
    flex-direction: column;
    align-items: center;
    gap: 25px;
  }

  .instagram-reels-creator .mobile-card,
  .instagram-reels-creator .aset-desa-card {
    width: 100%;
    max-width: 400px;
    height: 500px;
  }

  .instagram-reels-creator .aset-desa-card {
    height: auto;
    min-height: 500px;
  }

  .instagram-reels-creator .main-title {
    font-size: 32px;
  }

  .instagram-reels-creator .subtitle {
    font-size: 24px;
  }
}

@media (max-width: 480px) {
  .instagram-reels-creator {
    padding: 10px;
  }

  .instagram-reels-creator .mobile-card,
  .instagram-reels-creator .aset-desa-card {
    max-width: 350px;
    height: 450px;
  }

  .instagram-reels-creator .aset-desa-card {
    min-height: 450px;
  }

  .instagram-reels-creator .aset-desa-card .stats-grid {
    grid-template-columns: 1fr;
  }

  .instagram-reels-creator .main-title {
    font-size: 28px;
  }

  .instagram-reels-creator .subtitle {
    font-size: 20px;
  }

  .instagram-reels-creator .description {
    font-size: 14px;
  }
}

/* Remove parallax effect to prevent layout issues */
.instagram-reels-creator .background-image {
  transform: none !important;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Add click handlers for "Lihat Asset Desa" buttons
  const lihatButtons = document.querySelectorAll('.generate-btn, .view-details-btn');

  lihatButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      // Add click animation
      this.style.transform = 'scale(0.95)';
      setTimeout(() => {
        this.style.transform = '';
      }, 150);

      // Show loading state
      const originalText = this.textContent;
      this.textContent = 'Mengalihkan...';
      this.disabled = true;

      // Redirect after short delay to show feedback
      setTimeout(() => {
        window.location.href = '/aset';
      }, 800);
    });
  });

  // Add hover effects for cards
  const cards = document.querySelectorAll('.instagram-reels-creator .card');

  cards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.02)';
    });

    card.addEventListener('mouseleave', function() {
      this.style.transform = '';
    });
  });

  // Add loading animation on page load
  window.addEventListener('load', function() {
    const cards = document.querySelectorAll('.instagram-reels-creator .card');
const trendIndicator = document.querySelector('.trend-indicator');
if (trendIndicator) {
  const growthRate = {{ $growthRate }};
  if (growthRate < 0) {
    trendIndicator.classList.remove('positive');
    trendIndicator.style.color = '#ef4444'; // red
    trendIndicator.querySelector('.trend-icon').textContent = '↓';
  } else {
    trendIndicator.classList.add('positive');
    trendIndicator.style.color = '#4ade80'; // green
    trendIndicator.querySelector('.trend-icon').textContent = '↑';
  }
}

    cards.forEach((card, index) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';

      setTimeout(() => {
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, index * 200);
    });
    // Animate progress bar in ASET DESA card
const progressFill = document.querySelector('.aset-desa-card .progress-fill');
if (progressFill) {
  const utilizationRate = {{ $utilizationRate }};
  setTimeout(() => {
    progressFill.style.width = utilizationRate + '%';
  }, 1000);
}

// Initialize ApexCharts for statistics
const asetData = @json($aset);

// Ensure all conditions exist even if 0
const data = {
  baik: asetData.baik ?? 0,
  rusak: asetData.rusak ?? 0,
  hilang: asetData.hilang ?? 0,
  dipakai: asetData.dipakai ?? 0
};

const options = {
  series: [{
    name: 'Jumlah Aset',
    data: [data.baik, data.rusak, data.hilang, data.dipakai]
  }],
  chart: {
    type: 'bar',
    height: 200,
    toolbar: { show: false },
    background: 'transparent'
  },
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: '55%',
      endingShape: 'rounded'
    },
  },
  dataLabels: { enabled: false },
  colors: ['#667eea'],
  xaxis: {
    categories: ['Baik', 'Rusak', 'Hilang', 'Dipakai'],
    labels: {
      style: { colors: '#666', fontSize: '12px' },
      rotate: -45
    }
  },
  yaxis: {
    labels: { style: { colors: '#666', fontSize: '12px' } }
  },
  grid: { show: false },
  tooltip: { theme: 'light' }
};

const chart = new ApexCharts(document.querySelector("#stats-chart"), options);
chart.render();

  });
});


</script>

@endsection
