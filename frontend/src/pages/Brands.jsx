import React, { useEffect, useState } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { useNavigate } from 'react-router-dom';
import { getBrands } from '../services/api';
import './Brands.css';

const Brands = () => {
  const navigate = useNavigate();
  const [brands, setBrands] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchBrands();
  }, []);

  const fetchBrands = async () => {
    try {
      const response = await getBrands();
      setBrands(response.data.data);
      setLoading(false);
    } catch (error) {
      console.error('Error fetching brands:', error);
      setLoading(false);
    }
  };

  // Group brands by first letter
  const groupBrandsByLetter = () => {
    const grouped = {};
    brands.forEach(brand => {
      const firstLetter = brand.name.charAt(0).toUpperCase();
      if (!grouped[firstLetter]) {
        grouped[firstLetter] = [];
      }
      grouped[firstLetter].push(brand);
    });
    return grouped;
  };

  const handleBrandClick = (brandName, brandSlug) => {
    console.log(`Clicked on ${brandName}`);
    navigate(`/shop?brand=${brandSlug}`);
  };

  if (loading) {
    return (
      <div className="brands-page">
        <div className="brands-header">
          <Container>
            <h1 className="brands-title">Shop by Brand</h1>
            <p className="brands-subtitle">Loading brands...</p>
          </Container>
        </div>
      </div>
    );
  }

  const groupedBrands = groupBrandsByLetter();
  const sortedLetters = Object.keys(groupedBrands).sort();

  return (
    <div className="brands-page">
      <div className="brands-header">
        <Container>
          <h1 className="brands-title">Shop by Brand</h1>
          <p className="brands-subtitle">Browse our curated selection of premium brands</p>
        </Container>
      </div>

      <Container className="brands-content">
        <Row>
          {sortedLetters.map((letter) => (
            <Col md={4} lg={3} key={letter} className="brand-section-col">
              <div className="brand-section">
                <h2 className="brand-letter">{letter}</h2>
                <ul className="brand-list">
                  {groupedBrands[letter].map((brand, index) => (
                    <li key={index}>
                      <a 
                        href="#"
                        className="brand-link"
                        onClick={(e) => {
                          e.preventDefault();
                          handleBrandClick(brand.name, brand.slug);
                        }}
                      >
                        » {brand.name}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>
            </Col>
          ))}
        </Row>
      </Container>
    </div>
  );
};

export default Brands;