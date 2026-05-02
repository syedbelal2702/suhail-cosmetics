import React, { useEffect, useState } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { useNavigate, useParams, useLocation } from 'react-router-dom';
import axios from 'axios';
import { useCart } from '../context/CartContext';
import { useToast } from '../context/ToastContext';
import './Shop.css';

const Shop = () => {
  const navigate = useNavigate();
  const location = useLocation();
  const { categorySlug } = useParams();
  const [products, setProducts] = useState([]);
  const [allProducts, setAllProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [pageTitle, setPageTitle] = useState('All Products');
  const [currentPage, setCurrentPage] = useState(1);
  const [productsPerPage] = useState(20);
  const [mobileFilterOpen, setMobileFilterOpen] = useState(false);
  const { addToCart } = useCart();
  const { showToast } = useToast();
  
  // Filter states
  const [brands, setBrands] = useState([]);
  const [productLines, setProductLines] = useState([]);
  const [audiences, setAudiences] = useState([]);
  const [selectedBrands, setSelectedBrands] = useState([]);
  const [selectedProductLines, setSelectedProductLines] = useState([]);
  const [selectedAudiences, setSelectedAudiences] = useState([]);
  const [brandSearch, setBrandSearch] = useState('');
  const [lineSearch, setLineSearch] = useState('');
  const [audienceSearch, setAudienceSearch] = useState('');

  const API_BASE = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';
  const IMAGE_BASE = import.meta.env.VITE_IMAGE_URL || 'http://localhost:8000';

  useEffect(() => {
    fetchProducts();
    fetchFilters();
  }, [categorySlug, location.search]);

  const fetchProducts = async () => {
    setLoading(true);
    try {
      let apiUrl = `${API_BASE}/products`;
      
      if (categorySlug) {
        apiUrl += `?category=${categorySlug}`;
        const categoryNames = {
          'hair-care': 'Hair Care',
          'skin-care': 'Skin Care',
          'hair-pieces': 'Hair Pieces',
          'wigs': 'Wigs',
          'accessories': 'Accessories',
          'men': 'Men',
          'kids': 'Kids',
          'brands': 'Brands',
          'new': 'New Arrivals',
          'sale': 'Sale'
        };
        setPageTitle(categoryNames[categorySlug] || categorySlug.replace('-', ' '));
      } else {
        setPageTitle('All Products');
      }
      
      const brandSlug = new URLSearchParams(location.search).get('brand');
      if (brandSlug) {
        apiUrl += `?brand=${brandSlug}`;
      }
      
      const response = await axios.get(apiUrl);
      setAllProducts(response.data.data || []);
      setProducts(response.data.data || []);
      setLoading(false);
    } catch (error) {
      console.error('Error fetching products:', error);
      setLoading(false);
    }
  };

  const fetchFilters = async () => {
    try {
      const brandsRes = await axios.get(`${API_BASE}/brands`);
      setBrands(brandsRes.data.data || []);
      
      const linesRes = await axios.get(`${API_BASE}/product-lines`);
      setProductLines(linesRes.data.data || []);
      
      const audiencesRes = await axios.get(`${API_BASE}/audiences`);
      setAudiences(audiencesRes.data.data || []);
    } catch (error) {
      console.error('Error fetching filters:', error);
    }
  };

  const applyFilters = () => {
    let filtered = [...allProducts];
    
    if (selectedBrands.length > 0) {
      filtered = filtered.filter(p => selectedBrands.includes(p.brand?.id));
    }
    
    if (selectedProductLines.length > 0) {
      filtered = filtered.filter(p => selectedProductLines.includes(p.product_line?.id));
    }
    
    if (selectedAudiences.length > 0) {
      filtered = filtered.filter(p => selectedAudiences.includes(p.audience?.id));
    }
    
    setProducts(filtered);
    setCurrentPage(1);
  };

  useEffect(() => {
    applyFilters();
  }, [selectedBrands, selectedProductLines, selectedAudiences, allProducts]);

  const handleBrandChange = (brandId) => {
    setSelectedBrands(prev =>
      prev.includes(brandId) ? prev.filter(id => id !== brandId) : [...prev, brandId]
    );
  };

  const handleProductLineChange = (lineId) => {
    setSelectedProductLines(prev =>
      prev.includes(lineId) ? prev.filter(id => id !== lineId) : [...prev, lineId]
    );
  };

  const handleAudienceChange = (audienceId) => {
    setSelectedAudiences(prev =>
      prev.includes(audienceId) ? prev.filter(id => id !== audienceId) : [...prev, audienceId]
    );
  };

  const clearAllFilters = () => {
    setSelectedBrands([]);
    setSelectedProductLines([]);
    setSelectedAudiences([]);
    setBrandSearch('');
    setLineSearch('');
    setAudienceSearch('');
  };

  // Pagination
  const indexOfLastProduct = currentPage * productsPerPage;
  const indexOfFirstProduct = indexOfLastProduct - productsPerPage;
  const currentProducts = products.slice(indexOfFirstProduct, indexOfLastProduct);
  const totalPages = Math.ceil(products.length / productsPerPage);
  const startItem = (currentPage - 1) * productsPerPage + 1;
  const endItem = Math.min(currentPage * productsPerPage, products.length);

  const paginate = (pageNumber) => setCurrentPage(pageNumber);

  const filteredBrands = brands.filter(b => 
    b.name?.toLowerCase().includes(brandSearch.toLowerCase())
  );

  const filteredProductLines = productLines.filter(l => 
    l.name?.toLowerCase().includes(lineSearch.toLowerCase())
  );

  const filteredAudiences = audiences.filter(a => 
    a.name?.toLowerCase().includes(audienceSearch.toLowerCase())
  );

  const handleAddToCart = (product, e) => {
    e.stopPropagation();
    addToCart(product, 1);
    showToast(`${product.name} added to cart!`, 'success');
  };

  const goToProductDetail = (productId) => {
    navigate(`/product/${productId}`);
  };

  // Filter Sidebar Component
  const FilterSidebar = () => (
    <div className="filter-sidebar">
      <div className="filters-header">
        <h4>Shopping Options</h4>
        {((selectedBrands.length > 0) || (selectedProductLines.length > 0) || (selectedAudiences.length > 0)) && (
          <button className="clear-filters" onClick={clearAllFilters}>Clear All</button>
        )}
      </div>

      {/* Brand Filter */}
      <div className="filter-section">
        <h5>BRAND</h5>
        <div className="filter-search">
          <i className="fas fa-search"></i>
          <input 
            type="text" 
            placeholder="Search" 
            value={brandSearch}
            onChange={(e) => setBrandSearch(e.target.value)}
          />
        </div>
        <div className="filter-options">
          {filteredBrands.length > 0 ? (
            filteredBrands.map(brand => (
              <label key={brand.id} className="filter-option">
                <input 
                  type="checkbox" 
                  checked={selectedBrands.includes(brand.id)}
                  onChange={() => handleBrandChange(brand.id)}
                />
                <span>{brand.name}</span>
                <span className="count">({brand.products_count || 0})</span>
              </label>
            ))
          ) : (
            <div className="no-filter-results">No brands found</div>
          )}
        </div>
      </div>

      {/* Product Line Filter */}
      <div className="filter-section">
        <h5>PRODUCT LINE</h5>
        <div className="filter-search">
          <i className="fas fa-search"></i>
          <input 
            type="text" 
            placeholder="Search" 
            value={lineSearch}
            onChange={(e) => setLineSearch(e.target.value)}
          />
        </div>
        <div className="filter-options">
          {filteredProductLines.length > 0 ? (
            filteredProductLines.map(line => (
              <label key={line.id} className="filter-option">
                <input 
                  type="checkbox" 
                  checked={selectedProductLines.includes(line.id)}
                  onChange={() => handleProductLineChange(line.id)}
                />
                <span>{line.name}</span>
                <span className="count">({line.products_count || 0})</span>
              </label>
            ))
          ) : (
            <div className="no-filter-results">No product lines found</div>
          )}
        </div>
      </div>

      {/* Audience Filter */}
      <div className="filter-section">
        <h5>AUDIENCE</h5>
        <div className="filter-search">
          <i className="fas fa-search"></i>
          <input 
            type="text" 
            placeholder="Search" 
            value={audienceSearch}
            onChange={(e) => setAudienceSearch(e.target.value)}
          />
        </div>
        <div className="filter-options">
          {filteredAudiences.length > 0 ? (
            filteredAudiences.map(audience => (
              <label key={audience.id} className="filter-option">
                <input 
                  type="checkbox" 
                  checked={selectedAudiences.includes(audience.id)}
                  onChange={() => handleAudienceChange(audience.id)}
                />
                <span>{audience.name}</span>
                <span className="count">({audience.products_count || 0})</span>
              </label>
            ))
          ) : (
            <div className="no-filter-results">No audiences found</div>
          )}
        </div>
      </div>
    </div>
  );

  if (loading) {
    return (
      <Container className="text-center py-5">
        <h3>Loading products...</h3>
      </Container>
    );
  }

  return (
    <div className="shop-page">
      <div className="shop-header">
        <Container>
          <h1>{pageTitle}</h1>
          <p>Browse our collection of premium hair care products</p>
        </Container>
      </div>

      <Container className="py-4">
        <Row>
          {/* Desktop Sidebar Filters */}
          <Col lg={3} className="desktop-filters">
            <FilterSidebar />
          </Col>

          {/* Products Grid */}
          <Col lg={9}>
            {/* Mobile Filter Button and Results Info */}
            <div className="products-toolbar">
              <button 
                className="mobile-filter-btn"
                onClick={() => setMobileFilterOpen(true)}
              >
                <i className="fas fa-filter"></i> Filter
              </button>
              <div className="products-info">
                Items {startItem}-{endItem} of {products.length}
              </div>
            </div>

            {currentProducts.length === 0 ? (
              <div className="text-center py-5">
                <h4>No products found</h4>
                <button className="btn-shop-now" onClick={clearAllFilters}>
                  Clear Filters
                </button>
              </div>
            ) : (
              <>
                <Row className="products-grid">
                  {currentProducts.map((product) => (
                    <Col xs={6} md={4} lg={4} xl={4} key={product.id} className="mb-4">
                      <div className="product-card">
                        <div className="product-image" onClick={() => goToProductDetail(product.id)}>
                          {product.primary_image ? (
                            <img 
                              src={`${IMAGE_BASE}/${product.primary_image.image_path}`} 
                              alt={product.name}
                            />
                          ) : (
                            <img 
                              src="https://via.placeholder.com/300x300/f9f9f9/666666?text=No+Image" 
                              alt={product.name}
                            />
                          )}
                        </div>
                        <div className="product-info">
                          <h3 className="product-name" onClick={() => goToProductDetail(product.id)}>
                            {product.name}
                          </h3>
                          <p className="product-brand">{product.brand?.name}</p>
                          <p className="product-price">€{product.price}</p>
                          <button 
                            className="btn-add-to-cart" 
                            onClick={(e) => handleAddToCart(product, e)}
                          >
                            Add to Cart
                          </button>
                        </div>
                      </div>
                    </Col>
                  ))}
                </Row>

                {/* Pagination */}
                {totalPages > 1 && (
                  <div className="pagination-container">
                    <button 
                      className="page-btn"
                      onClick={() => paginate(currentPage - 1)}
                      disabled={currentPage === 1}
                    >
                      &laquo; Previous
                    </button>
                    
                    {[...Array(totalPages).keys()].map(number => (
                      <button
                        key={number + 1}
                        className={`page-btn ${currentPage === number + 1 ? 'active' : ''}`}
                        onClick={() => paginate(number + 1)}
                      >
                        {number + 1}
                      </button>
                    ))}
                    
                    <button 
                      className="page-btn"
                      onClick={() => paginate(currentPage + 1)}
                      disabled={currentPage === totalPages}
                    >
                      Next &raquo;
                    </button>
                  </div>
                )}
              </>
            )}
          </Col>
        </Row>
      </Container>

      {/* Mobile Filter Overlay */}
      {mobileFilterOpen && (
        <>
          <div className="mobile-filter-overlay" onClick={() => setMobileFilterOpen(false)}></div>
          <div className="mobile-filter-sidebar">
            <div className="mobile-filter-header">
              <h4>Filter Products</h4>
              <button className="mobile-filter-close" onClick={() => setMobileFilterOpen(false)}>
                <i className="fas fa-times"></i>
              </button>
            </div>
            <div className="mobile-filter-content">
              <FilterSidebar />
            </div>
            <div className="mobile-filter-footer">
              <button className="apply-filters-btn" onClick={() => setMobileFilterOpen(false)}>
                Apply Filters
              </button>
            </div>
          </div>
        </>
      )}
    </div>
  );
};

export default Shop;