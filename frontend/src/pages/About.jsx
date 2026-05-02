import React from 'react';
import { Container } from 'react-bootstrap';
import './About.css';

const About = () => {
  return (
    <div className="about-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">About us</span>
        </div>

        {/* Page Title */}
        <h1 className="about-title">About us</h1>

        {/* About Content */}
        <div className="about-content">
          
          {/* Company Description */}
          <section className="about-section">
            <p className="about-text">
              Suhail Cosmetics is an international renowned wholesaler, distributor, im-exporter in Hair Care products.<br />
              The company is founded in 1989 and based in Hoofddorp, 10-minutes away from Amsterdam Schiphol Airport, the Netherlands.<br />
              With 3 decades of experience in the Ethnic Hair Care industry, Suhail Cosmetics is well known for its service and expertise,<br />
              partly due to its business network including direct contacts with manufacturers and end users.
            </p>
          </section>

          {/* Supply Information */}
          <section className="about-section">
            <p className="about-text">
              Here at Suhail Cosmetics, we supply wholesalers and retailers with hair care products known worldwide.<br />
              This includes brands such as Bigen, Strength of Nature's DreamKids, African Pride Shea Butter, Motions, Just For Me,<br />
              Aunt Jackie's, Africa's Best Originals, ORS, Dax, Fantasia IC, Cantu, Shea Moisture, As I Am, KeraCare, EcoStyler,<br />
              Palmer's, The Mane Choice and many more.
            </p>
          </section>

          {/* Optional: Add some visual elements */}
          <div className="about-highlights">
            <div className="highlight-item">
              <div className="highlight-number">1989</div>
              <div className="highlight-label">Founded</div>
            </div>
            <div className="highlight-item">
              <div className="highlight-number">30+</div>
              <div className="highlight-label">Years Experience</div>
            </div>
            <div className="highlight-item">
              <div className="highlight-number">10 min</div>
              <div className="highlight-label">From Airport</div>
            </div>
            <div className="highlight-item">
              <div className="highlight-number">50+</div>
              <div className="highlight-label">Brands</div>
            </div>
          </div>
        </div>
      </Container>
    </div>
  );
};

export default About;