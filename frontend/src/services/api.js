import axios from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';

const API = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

// Get all products with optional filters
export const getProducts = (url = '/products') => API.get(url);

// Get single product by ID
export const getProduct = (id) => API.get(`/products/${id}`);

// Get categories
export const getCategories = () => API.get('/categories');

// Get brands
export const getBrands = () => API.get('/brands');

export default API;