import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import './MobileMenu.css';

const MobileMenu = ({ categories }) => {
  const [isOpen, setIsOpen] = useState(false);

  const toggleMenu = () => {
    setIsOpen(!isOpen);
    // Prevent body scroll when menu is open
    if (!isOpen) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
  };

  const closeMenu = () => {
    setIsOpen(false);
    document.body.style.overflow = '';
  };

  const menuItems = [
    { name: 'Home', link: '/' },
    ...categories.filter(cat => cat.name !== 'Sale' && cat.status).map(cat => ({
      name: cat.name,
      link: cat.name === 'Brands' ? '/brands' : `/category/${cat.slug}`
    })),
    { name: 'Sale', link: '/category/sale' }
  ];

  return (
    <>
      {/* Hamburger Button */}
      <button className={`mobile-hamburger ${isOpen ? 'open' : ''}`} onClick={toggleMenu}>
        <span></span>
        <span></span>
        <span></span>
      </button>

      {/* Mobile Menu Overlay */}
      <div className={`mobile-menu-overlay ${isOpen ? 'active' : ''}`} onClick={closeMenu}></div>

      {/* Mobile Menu Sidebar */}
      <div className={`mobile-menu-sidebar ${isOpen ? 'open' : ''}`}>
        <div className="mobile-menu-header">
          <div className="mobile-menu-logo">
            <i className="fas fa-store"></i>
            <span>Suhail Cosmetics</span>
          </div>
          <button className="mobile-menu-close" onClick={closeMenu}>
            <i className="fas fa-times"></i>
          </button>
        </div>
        
        <nav className="mobile-menu-nav">
          {menuItems.map((item, index) => (
            <Link 
              key={index} 
              to={item.link} 
              className="mobile-menu-link"
              onClick={closeMenu}
            >
              {item.name}
            </Link>
          ))}
        </nav>
        
        <div className="mobile-menu-footer">
          <a href="/login" className="mobile-menu-auth" onClick={closeMenu}>
            <i className="fas fa-user"></i> Login
          </a>
          <a href="/register" className="mobile-menu-auth" onClick={closeMenu}>
            <i className="fas fa-user-plus"></i> Register
          </a>
        </div>
      </div>
    </>
  );
};

export default MobileMenu;