# Configuration file for the Sphinx documentation builder.
#
# For the full list of built-in configuration values, see the documentation:
# https://www.sphinx-doc.org/en/master/usage/configuration.html

# -- Project information -----------------------------------------------------
# https://www.sphinx-doc.org/en/master/usage/configuration.html#project-information

project = 'RPX API Docs'
copyright = '2025, IT Department'
author = 'jova'
release = '1'

# -- General configuration ---------------------------------------------------
# https://www.sphinx-doc.org/en/master/usage/configuration.html#general-configuration

extensions = [
    'sphinxcontrib.httpdomain',
    'sphinx_wagtail_theme',
    'sphinxcontrib.openapi',
    'sphinx.ext.autodoc',
    'sphinx.ext.viewcode'
]

templates_path = ['_templates']
exclude_patterns = []

# -- Options for HTML output -------------------------------------------------
# https://www.sphinx-doc.org/en/master/usage/configuration.html#options-for-html-output

html_theme = "sphinx_wagtail_theme"
html_static_path = ['_static']

html_css_files = [
    'custom.css',
]

html_theme_options = {
    'menu_show_source': False, 
    'menu_show_view_source': False, 
    'github_url': None, 
}

html_theme_options = dict(
    project_name = "RPX API Docs",
    logo = "img/logorpx.png",
    logo_alt = "Wagtail",
    logo_height = 65,
    logo_url = "/",
    logo_width = 55,
)