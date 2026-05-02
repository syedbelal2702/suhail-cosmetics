import React, { useState } from 'react';
import { Form, Button, InputGroup } from 'react-bootstrap';
import { Search } from 'react-bootstrap-icons';

const SearchBar = () => {
  const [searchTerm, setSearchTerm] = useState('');

  const handleSearch = (e) => {
    e.preventDefault();
    // Will connect to search functionality later
    console.log('Searching for:', searchTerm);
  };

  return (
    <Form onSubmit={handleSearch} className="search-form">
      <InputGroup>
        <Form.Control
          type="text"
          placeholder="Search entire store here..."
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
          className="search-input"
        />
        <Button type="submit" variant="outline-secondary" className="search-button">
          <Search />
        </Button>
      </InputGroup>
    </Form>
  );
};

export default SearchBar;