# VietnamConnect - Project Roadmap

## Overview

VietnamConnect is an active Laravel 8 E-commerce/CMS project targeting the Vietnamese market. This roadmap tracks planned improvements and maintenance tasks.

**Last Updated:** May 2026
**Status:** Active maintenance

---

## Phase 1: Foundation (Completed)

### Completed Features
- [x] Laravel 8.54 base setup with Jetstream
- [x] Sanctum API authentication
- [x] Admin panel with custom Auth_admin middleware
- [x] Multi-language support (vi, fr, en, es)
- [x] Product catalog with color/size variants
- [x] Shopping cart integration
- [x] Coupon system
- [x] Order management
- [x] CMS (Posts, Portfolio, Pages, FAQ)
- [x] CKFinder file browser integration
- [x] Social login (Facebook, Google)
- [x] Contact form with PHPMailer

---

## Phase 2: Technical Debt

### Code Quality
- [ ] Refactor large controllers (CartController, PagesController, PageController)
  - Split into smaller, focused controller methods
  - Extract business logic to Lib classes
- [ ] Add type declarations to model properties
- [ ] Document model relationships with PHPDoc
- [ ] Create Request validation classes for form requests
- [ ] Add database indexes for frequently queried columns

### Testing
- [ ] Set up PHPUnit with existing phpunit.xml
- [ ] Create model factories for all 27 models
- [ ] Write unit tests for Lib classes (Order_lib, Product_lib, Coupon_lib)
- [ ] Write feature tests for admin CRUD operations
- [ ] Add integration tests for multi-language filtering

---

## Phase 3: Performance

### Optimizations
- [ ] Add database indexes on `lang` column (heavily filtered)
- [ ] Add indexes on `Post_Type` for content queries
- [ ] Implement eager loading for product listings
- [ ] Cache frequently accessed data (categories, config)
- [ ] Optimize image loading with lazy loading
- [ ] Add pagination to all list views (currently may load all)

### Query Optimization
- [ ] Review N+1 query issues in controllers
- [ ] Add composite indexes for color/size variant queries
- [ ] Optimize `where_language` scope with index hint
- [ ] Review and optimize product sorting queries

---

## Phase 4: Security

### Hardening
- [ ] Implement CSRF on all admin forms (verify existing)
- [ ] Add rate limiting to login endpoints
- [ ] Add password strength requirements
- [ ] Audit file upload validation
- [ ] Review and sanitize CKEditor content output
- [ ] Add environment-based API key management

### Admin Security
- [ ] Add audit logging for admin actions
- [ ] Implement session timeout for admin
- [ ] Add IP whitelist option for admin access
- [ ] Two-factor authentication for admin

---

## Phase 5: Feature Enhancements

### E-commerce
- [ ] Product stock alerts
- [ ] Advanced coupon conditions (date ranges, user limits)
- [ ] Order status email notifications
- [ ] Product comparison feature
- [ ] Wishlist persistence (currently uses session)
- [ ] Related products recommendations

### CMS
- [ ] Scheduled post publishing
- [ ] SEO meta tags per language
- [ ] Sitemap generation
- [ ] Related posts linking

### User Experience
- [ ] Product quick view modal
- [ ] Infinite scroll for product listings
- [ ] Recently viewed products
- [ ] Guest checkout option

---

## Phase 6: Deployment & DevOps

### Infrastructure
- [ ] Docker configuration for local development
- [ ] CI/CD pipeline setup
- [ ] Automated database migrations
- [ ] Environment-specific configuration
- [ ] Log management and monitoring

### Documentation
- [ ] API documentation (if adding REST API)
- [ ] Admin user manual
- [ ] Deployment guide
- [ ] Update existing docs with new features

---

## Phase 7: Future Considerations

### Scalability
- [ ] Redis for session/cart caching
- [ ] Queue-based email sending (currently sync)
- [ ] Database read replicas for queries
- [ ] CDN for static assets

### Internationalization
- [ ] Currency conversion
- [ ] Shipping zone management
- [ ] Payment gateway integration (local Vietnamese gateways)
- [ ] RTL language support preparation

### Analytics
- [ ] Product view tracking
- [ ] Conversion tracking
- [ ] Admin dashboard with charts

---

## Priority Matrix

| Priority | Item | Effort | Impact |
|----------|------|--------|--------|
| High | Refactor large controllers | High | Code quality |
| High | Add database indexes | Low | Performance |
| High | Security audit | Medium | Security |
| Medium | Create Request classes | Medium | Code quality |
| Medium | Unit tests for Lib classes | Medium | Test coverage |
| Medium | Session timeout for admin | Low | Security |
| Low | Docker setup | Medium | DevOps |
| Low | Analytics dashboard | High | Business |

---

## Changelog

### v1.0 (Late 2021)
- Initial Laravel 8.54 setup
- Jetstream + Sanctum auth
- Admin panel with custom middleware
- Multi-language support
- Product/category management
- Shopping cart
- CMS (posts, portfolio, pages)

### v1.1 (2022)
- Social login (Facebook, Google)
- CKFinder integration
- Coupon system improvements
- Order management enhancements

### v1.2 (2025)
- Multi-language bug fixes
- Security patches
- Admin UI improvements

---

## Notes

- Project uses Laravel 8.54 (not latest Laravel 10/11)
- PHP 7.3+ compatibility maintained
- Vietnamese primary language
- Admin and frontend auth are separate systems
- Global `where_language` scope affects all content queries