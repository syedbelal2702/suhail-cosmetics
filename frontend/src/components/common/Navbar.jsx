import React from 'react';
import { Link } from 'react-router-dom';

const Navbar = () => {
  const menuItems = [
    { name: 'BRANDS', link: '/brands' },
    { name: 'NEW', link: '/category/new' },
    { name: 'HAIR CARE', link: '/category/hair-care' },
    { name: 'SKIN CARE', link: '/category/skin-care' },
    { name: 'HAIR PIECES', link: '/category/hair-pieces' },
    { name: 'WIGS', link: '/category/wigs' },
    { name: 'ACCESSORIES', link: '/category/accessories' },
    { name: 'MEN', link: '/category/men' },
    { name: 'KIDS', link: '/category/kids' }
  ];

  return (
    <div className="main-navbar">
      {menuItems.map((item, index) => (
        <Link key={index} to={item.link} className="nav-link-item">
          {item.name}
        </Link>
      ))}
    </div>
  );

 
};

export default Navbar;