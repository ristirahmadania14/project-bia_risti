import React, { useState, useEffect } from 'react';

const Navbar = () => {
    const [isScrolled, setIsScrolled] = useState(false);
    const [activeLink, setActiveLink] = useState('home');
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
    const [isMobile, setIsMobile] = useState(false);

    useEffect(() => {
        const handleScroll = () => {
            setIsScrolled(window.scrollY > 50);
        };

        const handleResize = () => {
            setIsMobile(window.innerWidth <= 768);
            if (window.innerWidth > 768) {
                setIsMobileMenuOpen(false);
            }
        };

        // Check initial size
        handleResize();

        window.addEventListener('scroll', handleScroll);
        window.addEventListener('resize', handleResize);
        
        return () => {
            window.removeEventListener('scroll', handleScroll);
            window.removeEventListener('resize', handleResize);
        };
    }, []);

    const handleLinkClick = (e, link) => {
        e.preventDefault();
        setActiveLink(link);
        
        if (link === 'home') {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            const element = document.querySelector(`#${link}`);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth' });
            }
        }
    };

    return (
        <header 
            id="header" 
            className={`fixed-top d-flex align-items-center ${isScrolled ? 'header-scrolled' : 'header-transparent'}`}
            style={{
                background: isScrolled ? '#1a3250' : '#1a3250',
                transition: 'all 0.3s ease',
                zIndex: 1000,
                padding: '12px 0'
            }}
        >
            <div className="container-fluid">
                <div className="row justify-content-center align-items-center">
                    <div className="col-xl-11 d-flex align-items-center justify-content-between">
                        {/* Logo Section */}
                        <div className="logo-section d-flex align-items-center" style={{ gap: '12px' }}>
                            <a href="#hero" style={{ textDecoration: 'none', display: 'flex', alignItems: 'center', gap: '12px' }}>
                                <img 
                                    src="https://bia.kotabogor.go.id/assets/landing/img/bia.png" 
                                    alt="Bogor Innovation Award"
                                    style={{ 
                                        width: '48px', 
                                        height: 'auto',
                                        objectFit: 'contain'
                                    }}
                                />
                                <div>
                                    <h1 
                                        className="mb-0" 
                                        style={{
                                            fontSize: '20px',
                                            fontWeight: '700',
                                            color: '#ffffff',
                                            letterSpacing: '0.02em',
                                            lineHeight: '1.2',
                                            margin: 0
                                        }}
                                    >
                                        BOGOR INNOVATION AWARD
                                    </h1>
                                    <p 
                                        className="mb-0" 
                                        style={{
                                            fontSize: '11px',
                                            color: 'rgba(255, 255, 255, 0.8)',
                                            fontWeight: '400',
                                            letterSpacing: '0.05em',
                                            textTransform: 'uppercase',
                                            margin: 0
                                        }}
                                    >
                                        EVENT PLATFORM
                                    </p>
                                </div>
                            </a>
                        </div>

                        {/* Navigation Links */}
                        <nav id="navbar" className="navbar">
                            <ul 
                                className={isMobileMenuOpen ? 'mobile-open' : ''} 
                                style={{
                                    display: isMobile ? (isMobileMenuOpen ? 'flex' : 'none') : 'flex',
                                    listStyle: 'none',
                                    margin: 0,
                                    padding: 0,
                                    gap: '32px',
                                    alignItems: 'center',
                                    flexDirection: isMobile ? 'column' : 'row'
                                }}
                            >
                                <li>
                                    <a 
                                        className={`nav-link scrollto ${activeLink === 'home' ? 'active' : ''}`}
                                        href="#hero"
                                        onClick={(e) => handleLinkClick(e, 'home')}
                                        style={{
                                            color: activeLink === 'home' ? '#60a5fa' : '#ffffff',
                                            fontWeight: '600',
                                            fontSize: '14px',
                                            textDecoration: 'none',
                                            position: 'relative',
                                            paddingBottom: '4px',
                                            transition: 'color 0.3s ease'
                                        }}
                                    >
                                        Home
                                        {activeLink === 'home' && (
                                            <span style={{
                                                position: 'absolute',
                                                bottom: 0,
                                                left: 0,
                                                right: 0,
                                                height: '2px',
                                                background: '#60a5fa',
                                                borderRadius: '2px'
                                            }}></span>
                                        )}
                                    </a>
                                </li>
                                <li>
                                    <a 
                                        className="nav-link"
                                        href="https://bia.kotabogor.go.id/login"
                                        style={{
                                            color: '#ffffff',
                                            fontWeight: '600',
                                            fontSize: '14px',
                                            textDecoration: 'none',
                                            transition: 'color 0.3s ease'
                                        }}
                                        onMouseEnter={(e) => e.target.style.color = '#60a5fa'}
                                        onMouseLeave={(e) => e.target.style.color = '#ffffff'}
                                    >
                                        Masuk/Daftar
                                    </a>
                                </li>
                            </ul>
                            <i 
                                className={`bi ${isMobileMenuOpen ? 'bi-x' : 'bi-list'} mobile-nav-toggle`}
                                style={{ 
                                    color: '#ffffff',
                                    fontSize: '24px',
                                    cursor: 'pointer',
                                    display: isMobile ? 'block' : 'none'
                                }}
                                onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
                            ></i>
                        </nav>

                        {/* Action Buttons */}
                        <div className="action-buttons d-flex align-items-center" style={{ gap: '12px' }}>
                            <a
                                href="https://bia.kotabogor.go.id/login"
                                className="btn-register"
                                style={{
                                    background: '#e5e7eb',
                                    color: '#374151',
                                    border: 'none',
                                    borderRadius: '8px',
                                    padding: '10px 20px',
                                    fontSize: '14px',
                                    fontWeight: '600',
                                    display: 'flex',
                                    alignItems: 'center',
                                    gap: '8px',
                                    cursor: 'pointer',
                                    transition: 'all 0.3s ease',
                                    textDecoration: 'none'
                                }}
                                onMouseEnter={(e) => {
                                    e.target.style.background = '#d1d5db';
                                    e.target.style.transform = 'translateY(-2px)';
                                }}
                                onMouseLeave={(e) => {
                                    e.target.style.background = '#e5e7eb';
                                    e.target.style.transform = 'translateY(0)';
                                }}
                            >
                                <i className="bi bi-person" style={{ fontSize: '16px' }}></i>
                                Daftar
                            </a>
                            <a
                                href="https://bia.kotabogor.go.id/login"
                                className="btn-login"
                                style={{
                                    background: '#2563eb',
                                    color: '#ffffff',
                                    border: 'none',
                                    borderRadius: '8px',
                                    padding: '10px 20px',
                                    fontSize: '14px',
                                    fontWeight: '600',
                                    display: 'flex',
                                    alignItems: 'center',
                                    gap: '8px',
                                    cursor: 'pointer',
                                    transition: 'all 0.3s ease',
                                    textDecoration: 'none'
                                }}
                                onMouseEnter={(e) => {
                                    e.target.style.background = '#1d4ed8';
                                    e.target.style.transform = 'translateY(-2px)';
                                }}
                                onMouseLeave={(e) => {
                                    e.target.style.background = '#2563eb';
                                    e.target.style.transform = 'translateY(0)';
                                }}
                            >
                                <i className="bi bi-box-arrow-in-right" style={{ fontSize: '16px' }}></i>
                                Masuk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    );
};

export default Navbar;
