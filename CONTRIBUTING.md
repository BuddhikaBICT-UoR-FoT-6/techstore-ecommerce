# Contributing to TechStore.lk

Thank you for your interest in contributing to TechStore.lk! This document provides guidelines for contributing to this project.

## How to Contribute

### Reporting Issues

1. **Check existing issues** first to avoid duplicates
2. **Use clear, descriptive titles** for issues
3. **Provide detailed information** including:
   - Steps to reproduce the issue
   - Expected vs actual behavior
   - Screenshots (if applicable)
   - Browser/environment details

### Submitting Changes

1. **Fork the repository**
2. **Create a feature branch** from `main`:
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Make your changes** following the coding standards
4. **Test thoroughly** before submitting
5. **Commit with clear messages**:
   ```bash
   git commit -m "Add: brief description of changes"
   ```
6. **Push to your fork**:
   ```bash
   git push origin feature/your-feature-name
   ```
7. **Create a Pull Request**

### Coding Standards

#### PHP
- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Add comments for complex logic
- Validate all user inputs
- Use prepared statements for database queries

#### HTML/CSS
- Use semantic HTML5 elements
- Maintain consistent indentation (2 spaces)
- Follow BEM methodology for CSS classes
- Ensure responsive design compatibility

#### JavaScript
- Use ES6+ features where appropriate
- Follow consistent naming conventions
- Add JSDoc comments for functions
- Avoid global variables

### Security Guidelines

- **Never commit sensitive data** (passwords, API keys, etc.)
- **Validate and sanitize** all user inputs
- **Use prepared statements** for database operations
- **Implement proper authentication** checks
- **Follow OWASP security practices**

### Database Changes

- Create migration scripts for schema changes
- Test with sample data
- Document any new tables or columns
- Ensure backward compatibility when possible

### Testing

- Test all functionality before submitting
- Include both positive and negative test cases
- Test on different browsers and devices
- Verify database operations work correctly

### Pull Request Guidelines

#### Before Submitting
- [ ] Code follows project standards
- [ ] All tests pass
- [ ] Documentation is updated
- [ ] No sensitive data is included
- [ ] Changes are tested thoroughly

#### PR Description Should Include
- Clear description of changes
- Reason for the changes
- Screenshots (for UI changes)
- Testing steps performed
- Any breaking changes

### Code Review Process

1. **Automated checks** must pass
2. **At least one reviewer** approval required
3. **Address feedback** promptly
4. **Squash commits** if requested
5. **Rebase** on main branch if needed

### Development Setup

1. **Clone your fork**:
   ```bash
   git clone https://github.com/yourusername/techstore-ecommerce.git
   ```

2. **Set up upstream remote**:
   ```bash
   git remote add upstream https://github.com/original/techstore-ecommerce.git
   ```

3. **Install dependencies** (if any)

4. **Set up local database** following README instructions

5. **Create feature branch**:
   ```bash
   git checkout -b feature/your-feature
   ```

### Commit Message Format

Use the following format for commit messages:

```
Type: Brief description (50 chars max)

Detailed explanation if needed (wrap at 72 chars)

- Bullet points for multiple changes
- Reference issues with #issue-number
```

**Types:**
- `Add:` New features
- `Fix:` Bug fixes
- `Update:` Modifications to existing features
- `Remove:` Deleted features/code
- `Docs:` Documentation changes
- `Style:` Code formatting changes
- `Refactor:` Code restructuring
- `Test:` Adding or updating tests

### Getting Help

- **Check the documentation** first
- **Search existing issues** for similar problems
- **Ask questions** in issue discussions
- **Be respectful** and patient

### Recognition

Contributors will be acknowledged in:
- README.md contributors section
- Release notes for significant contributions
- Project documentation

Thank you for contributing to TechStore.lk!