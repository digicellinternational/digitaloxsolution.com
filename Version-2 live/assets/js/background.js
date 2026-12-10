/**
 * Dream Stars Background Effect
 * Premium, floating bioluminescent particles with fusion/fission.
 */
(function () {
  'use strict';

  const canvas = document.getElementById('dream-stars-canvas');
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  
  // ADA Compliance: Disable animation if the user prefers reduced motion
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReducedMotion) {
    canvas.style.display = 'none';
    return;
  }

  let width, height;
  let particles = [];
  const particleCount = 60; // Keep this low for premium performance and subtlety
  const connectionDistance = 150; // How close they need to be to connect (fuse)
  
  // Brand Colors
  const colors = ['#0D7A3A', '#90D35E', '#3D785D', '#FFFFFF'];

  function resize() {
    width = canvas.width = window.innerWidth;
    height = canvas.height = window.innerHeight;
  }

  window.addEventListener('resize', resize);
  resize();

  class Particle {
    constructor() {
      this.x = Math.random() * width;
      this.y = Math.random() * height;
      
      // Slow, floating movement
      this.vx = (Math.random() - 0.5) * 0.6;
      this.vy = (Math.random() - 0.5) * 0.6;
      
      this.radius = Math.random() * 2 + 1;
      this.color = colors[Math.floor(Math.random() * colors.length)];
      
      // For the "breathing" (fission/fusion) effect
      this.pulseSpeed = Math.random() * 0.02 + 0.01;
      this.pulseAngle = Math.random() * Math.PI * 2;
      this.baseRadius = this.radius;
    }

    update() {
      this.x += this.vx;
      this.y += this.vy;

      // Wrap around edges seamlessly
      if (this.x < 0) this.x = width;
      if (this.x > width) this.x = 0;
      if (this.y < 0) this.y = height;
      if (this.y > height) this.y = 0;

      // Pulsing effect (Fission/Fusion illusion)
      this.pulseAngle += this.pulseSpeed;
      this.radius = this.baseRadius + Math.sin(this.pulseAngle) * 0.5;
    }

    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
      ctx.fillStyle = this.color;
      
      // Add a glowing effect
      ctx.shadowBlur = 10;
      ctx.shadowColor = this.color;
      
      ctx.fill();
      ctx.closePath();
    }
  }

  function init() {
    particles = [];
    for (let i = 0; i < particleCount; i++) {
      particles.push(new Particle());
    }
  }

  function animate() {
    // Check theme (Pause animation if in light mode to save battery)
    const currentTheme = document.documentElement.getAttribute('data-theme');
    if (currentTheme === 'light') {
      requestAnimationFrame(animate);
      return; 
    }

    ctx.clearRect(0, 0, width, height);
    
    // Reset shadow for lines
    ctx.shadowBlur = 0;

    for (let i = 0; i < particles.length; i++) {
      particles[i].update();
      particles[i].draw();

      // Fission/Fusion effect: Connect close particles
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const distance = Math.sqrt(dx * dx + dy * dy);

        if (distance < connectionDistance) {
          // Opacity based on distance (closer = more visible)
          const opacity = 1 - (distance / connectionDistance);
          
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          
          // Use a subtle teal/lime color for the connections
          ctx.strokeStyle = `rgba(144, 211, 94, ${opacity * 0.15})`; 
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }
    }

    requestAnimationFrame(animate);
  }

  init();
  animate();
})();