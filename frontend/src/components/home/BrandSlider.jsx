import React, { useState, useEffect } from 'react';
import { Container } from 'react-bootstrap';
import './BrandSlider.css';
// Import your brand images
import brand1 from '../../assets/brand1.png';
import brand2 from '../../assets/brand2.png';
import brand3 from '../../assets/brand3.png';
import brand4 from '../../assets/brand4.png';
import brand5 from '../../assets/brand5.jpg';
import brand6 from '../../assets/brand6.png';
import brand7 from '../../assets/brand7.jpg';
import brand8 from '../../assets/brand8.png';


const BrandSlider = () => {
  // Brand data - Use generic names, you can replace images later
   const allBrands = [
    { id: 1, name: 'KhanMountain', logo: brand1 },
    { id: 2, name: 'Coca-Cola', logo: brand2 },
    { id: 3, name: 'DREAM MIXERS', logo: brand3 },
    { id: 4, name: 'MIELLE', logo: brand4 },
    { id: 5, name: 'As I AM', logo: brand5 },
    { id: 6, name: 'cantu', logo: brand6 },
    { id: 7, name: 'BEST OF THE BEST', logo: brand7 },
    { id: 8, name: 'ORS OLIVE OIL', logo: brand8 },
  
  ];

  const [currentStartIndex, setCurrentStartIndex] = useState(0);

  // Get 6 brands starting from currentStartIndex
  const getVisibleBrands = () => {
    const brands = [];
    for (let i = 0; i < 6; i++) {
      const index = (currentStartIndex + i) % allBrands.length;
      brands.push(allBrands[index]);
    }
    return brands;
  };

  const visibleBrands = getVisibleBrands();

  // Auto change brands every 2 seconds - shift by 1 position
  useEffect(() => {
    const interval = setInterval(() => {
      setCurrentStartIndex((prevIndex) => (prevIndex + 1) % allBrands.length);
    }, 2000);

    return () => clearInterval(interval);
  }, []);

  const handleBrandClick = (brandName) => {
    console.log(`Clicked on ${brandName}`);
    // Later: navigate to shop with brand filter
  };

  return (
    <section className="brand-slider-section">
      <Container>
        <div className="brand-carousel">
          <div className="brand-grid">
            {visibleBrands.map((brand, index) => (
              <div 
                key={`${brand.id}-${currentStartIndex}-${index}`} 
                className="brand-item"
                onClick={() => handleBrandClick(brand.name)}
              >
                <div className="brand-logo-wrapper">
                  <img 
                    src={brand.logo} 
                    alt={brand.name} 
                    className="brand-logo"
                  />
                </div>
              </div>
            ))}
          </div>
        </div>
      </Container>
    </section>
  );
};

export default BrandSlider;