import React, { useState, useEffect } from 'react';

const Hero = () => {
    const [currentSlide, setCurrentSlide] = useState(0);

    // Hero slides data - bisa diganti dengan data dari props atau API
    // Menggunakan gambar ocean yang mirip dengan referensi
    const slides = [
        {
            title: "Event Menarik Minggu Ini",
            subtitle: "Jangan lewatkan event-event terbaik untuk Anda",
            backgroundImage: "https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=2070&auto=format&fit=crop"
        }
    ];

    // Fallback ke gambar lokal jika ada
    const defaultBackground = slides[0].backgroundImage;

    useEffect(() => {
        // Auto slide functionality jika ada multiple slides
        if (slides.length > 1) {
            const interval = setInterval(() => {
                setCurrentSlide((prev) => (prev + 1) % slides.length);
            }, 5000);
            return () => clearInterval(interval);
        }
    }, [slides.length]);

    const goToSlide = (index) => {
        setCurrentSlide(index);
    };

    return (
        <section 
            id="hero" 
            style={{
                position: 'relative',
                width: '100%',
                minHeight: '85vh',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                overflow: 'hidden',
                marginTop: '0'
            }}
        >
            {/* Background Image with Overlay */}
            <div
                style={{
                    position: 'absolute',
                    top: 0,
                    left: 0,
                    width: '100%',
                    height: '100%',
                    backgroundImage: `url(${slides[currentSlide].backgroundImage || defaultBackground})`,
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    backgroundRepeat: 'no-repeat',
                    zIndex: 1
                }}
            >
                {/* Dark Ocean-like Overlay untuk kontras teks - mirip dengan referensi */}
                <div
                    style={{
                        position: 'absolute',
                        top: 0,
                        left: 0,
                        width: '100%',
                        height: '100%',
                        background: 'linear-gradient(180deg, rgba(15, 23, 42, 0.7) 0%, rgba(26, 50, 80, 0.85) 50%, rgba(15, 23, 42, 0.9) 100%)',
                        zIndex: 2
                    }}
                ></div>
            </div>

            {/* Content */}
            <div
                className="hero-container"
                style={{
                    position: 'relative',
                    zIndex: 3,
                    textAlign: 'center',
                    padding: '120px 20px 80px',
                    maxWidth: '1200px',
                    margin: '0 auto',
                    width: '100%'
                }}
            >
                <h1
                    style={{
                        fontSize: 'clamp(32px, 5vw, 64px)',
                        fontWeight: '700',
                        color: '#ffffff',
                        marginBottom: '24px',
                        lineHeight: '1.2',
                        textShadow: '0 4px 20px rgba(0, 0, 0, 0.3)',
                        letterSpacing: '0.02em'
                    }}
                >
                    {slides[currentSlide].title}
                </h1>
                <p
                    style={{
                        fontSize: 'clamp(16px, 2vw, 24px)',
                        color: 'rgba(255, 255, 255, 0.95)',
                        fontWeight: '400',
                        lineHeight: '1.6',
                        maxWidth: '800px',
                        margin: '0 auto',
                        textShadow: '0 2px 10px rgba(0, 0, 0, 0.2)'
                    }}
                >
                    {slides[currentSlide].subtitle}
                </p>
            </div>

            {/* Carousel Indicators */}
            {slides.length > 1 && (
                <div
                    style={{
                        position: 'absolute',
                        bottom: '40px',
                        left: '50%',
                        transform: 'translateX(-50%)',
                        zIndex: 4,
                        display: 'flex',
                        gap: '12px',
                        alignItems: 'center'
                    }}
                >
                    {slides.map((_, index) => (
                        <button
                            key={index}
                            onClick={() => goToSlide(index)}
                            style={{
                                width: currentSlide === index ? '32px' : '12px',
                                height: '12px',
                                borderRadius: '6px',
                                border: 'none',
                                background: currentSlide === index ? '#ffffff' : 'rgba(255, 255, 255, 0.4)',
                                cursor: 'pointer',
                                transition: 'all 0.3s ease',
                                padding: 0
                            }}
                            aria-label={`Go to slide ${index + 1}`}
                        ></button>
                    ))}
                </div>
            )}
        </section>
    );
};

export default Hero;
