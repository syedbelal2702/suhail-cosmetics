import React from 'react';
import { Container } from 'react-bootstrap';
import './Disclaimer.css';

const Disclaimer = () => {
  return (
    <div className="disclaimer-page">
      <Container>
        {/* Breadcrumb Navigation */}
        <div className="breadcrumb">
          <a href="/" className="breadcrumb-link">Home</a>
          <span className="breadcrumb-separator"></span>
          <span className="breadcrumb-current">Disclaimer</span>
        </div>

        {/* Page Title */}
        <h1 className="disclaimer-title">Disclaimer</h1>

        {/* Disclaimer Content */}
        <div className="disclaimer-content">
          
          {/* General Section */}
          <section className="disclaimer-section">
            <h2 className="section-title">General</h2>
            <p className="section-text">
              Suhail Trading B.V. (Chamber of Commerce 80728685), hereinafter referred to as Suhail Cosmetics, grants you access to www.SuhailCosmetics.com (the Website) and the texts, images and other materials on it. Suhail Cosmetics reserves the right to change or remove content at any time without having to inform you thereof.
            </p>
            <p className="section-text">
              The information on the Website is intended to be non-binding and not as a concrete offer to conclude an agreement, unless the possibility is offered to immediately purchase a certain standard product or service. Whenever this is the case, you are required to accept our general terms and conditions by ticking a box.
            </p>
          </section>

          {/* Limitation of Liability Section */}
          <section className="disclaimer-section">
            <h2 className="section-title">Limitation of Liability</h2>
            <p className="section-text">
              Although we strive to make the Website as useful and valuable as possible for you, the materials offered on the Website are provided without warranty of any kind. We do not accept liability for any damage resulting from your use of the Website.
            </p>
            <p className="section-text">
              As with any website, the prices on the Website are subject to type and programming errors. We reserve the right to correct such errors at any time. If you believe a price is incorrect, please inform us thereof.
            </p>
          </section>

          {/* Copyright Section */}
          <section className="disclaimer-section">
            <h2 className="section-title">Copyright</h2>
            <p className="section-text">
              All intellectual property rights in this Website are owned by Suhail Cosmetics. Copying, dissemination and any other use of these materials is prohibited without written permission from Suhail Cosmetics, except and only to the extent provided in regulations of mandatory law (such as right to quote), unless otherwise indicated in specific materials.
            </p>
          </section>

          {/* Other Section */}
          <section className="disclaimer-section">
            <h2 className="section-title">Other</h2>
            <p className="section-text">
              This disclaimer can change after time.
            </p>
          </section>
        </div>
      </Container>
    </div>
  );
};

export default Disclaimer;