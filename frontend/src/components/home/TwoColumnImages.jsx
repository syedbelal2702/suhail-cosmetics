import React from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import './TwoColumnImages.css';

// Import your images
import leftBanner from '../../assets/left-banner.jpg';
import rightBanner from '../../assets/right-banner.jpg';

const TwoColumnImages = () => {
  return (
    <section className="two-column-section">
      <Container>
        <Row className="g-4">
          {/* Left Image */}
          <Col md={6}>
            <div className="image-card left-image">
              <img 
                src={leftBanner} 
                alt="Left Banner" 
                className="img-fluid rounded-image"
              />
            </div>
          </Col>

          {/* Right Image */}
          <Col md={6}>
            <div className="image-card right-image">
              <img 
                src={rightBanner} 
                alt="Right Banner" 
                className="img-fluid rounded-image"
              />
            </div>
          </Col>
        </Row>
      </Container>
    </section>
  );
};

export default TwoColumnImages;