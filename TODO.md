# Visitor Home Page Pro Enhancement

**New Task:** Premium landing page with hero, services, before/after, testimonials, coaches, pricing/contact.

**Plan:**
1. Migration: transformations table (client_name, image_before, image_after, description)
2. ManagerController: storeTransformation, list
3. Routes/views: manager/transformations (admin upload), home shows before/after slider
4. visitor/index.blade.php: Hero video, services icons, transformations slider, testimonials carousel, coaches grid, pricing grid, contact form.

**Dependent:** migration, Transformation model, ManagerController, visitor/index, manager/transformations views.

**Steps:**
- [ ] 1. Transformation migration + migrate
- [ ] 2. Model + controller methods
- [ ] 3. Visitor/index full redesign
- [ ] 4. Admin upload form
