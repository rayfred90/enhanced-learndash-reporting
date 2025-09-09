/**
 * World Map Implementation for LearnDash Enhanced Reporting
 * Uses SVG world map for visualizing learner distribution by country
 * Features: Zoom, Pan, Africa-centered view, Country labels
 */

class LERWorldMap {
    constructor(containerId, data = {}) {
        this.containerId = containerId;
        this.container = document.getElementById(containerId);
        this.data = data;
        this.maxValue = 0;
        this.colors = {
            default: '#e0e0e0',
            noData: '#f5f5f5',
            minColor: '#e3f2fd',
            maxColor: '#1976d2'
        };
        
        // Country code to name mapping
        this.countryCodeMap = {
            AE: "United Arab Emirates",
            AF: "Afghanistan",
            AG: "Antigua and Barbuda",
            AI: "Anguilla",
            AL: "Albania",
            AM: "Armenia",
            AO: "Angola",
            AR: "Argentina",
            AS: "American Samoa",
            AT: "Austria",
            AU: "Australia",
            AW: "Aruba",
            AZ: "Azerbaijan",
            BA: "Bosnia and Herzegovina",
            BB: "Barbados",
            BD: "Bangladesh",
            BE: "Belgium",
            BF: "Burkina Faso",
            BG: "Bulgaria",
            BH: "Bahrain",
            BI: "Burundi",
            BJ: "Benin",
            BL: "Saint-Barthélemy",
            BM: "Bermuda",
            BN: "Brunei",
            BO: "Bolivia",
            BQBO: "Netherlands",
            BQSA: "Saba (Netherlands)",
            BQSE: "St. Eustatius (Netherlands)",
            BR: "Brazil",
            BS: "Bahamas",
            BT: "Bhutan",
            BW: "Botswana",
            BY: "Belarus",
            BZ: "Belize",
            CA: "Canada",
            CD: "Democratic Republic of the Congo",
            CF: "Central African Republic",
            CG: "Republic of Congo",
            CH: "Switzerland",
            CI: "Côte d'Ivoire",
            CL: "Chile",
            CM: "Cameroon",
            CN: "China",
            CO: "Colombia",
            CR: "Costa Rica",
            CU: "Cuba",
            CV: "Cape Verde",
            CW: "Curaco (Netherlands)",
            CY: "Cyprus",
            CZ: "Czech Republic",
            DE: "Germany",
            DJ: "Djibouti",
            DK: "Denmark",
            DM: "Dominica",
            DO: "Dominican Republic",
            DZ: "Algeria",
            EC: "Ecuador",
            EE: "Estonia",
            EG: "Egypt",
            EH: "Western Sahara",
            ER: "Eritrea",
            ES: "Spain",
            ET: "Ethiopia",
            FI: "Finland",
            FJ: "Fiji",
            FK: "Falkland Islands",
            FM: "Micronesia",
            FO: "Faeroe Islands",
            FR: "France",
            GA: "Gabon",
            GB: "United Kingdom",
            GD: "Grenada",
            GE: "Georgia",
            GF: "France",
            GH: "Ghana",
            GL: "Greenland",
            GM: "The Gambia",
            GN: "Guinea",
            GP: "Guadeloupe (France)",
            GQ: "Equatorial Guinea",
            GR: "Greece",
            GT: "Guatemala",
            GU: "Guam",
            GW: "Guinea-Bissau",
            GY: "Guyana",
            HN: "Honduras",
            HR: "Croatia",
            HT: "Haiti",
            HU: "Hungary",
            IC: "Canary Islands (Spain)",
            ID: "Indonesia",
            IE: "Ireland",
            IL: "Israel",
            IN: "India",
            IQ: "Iraq",
            IR: "Iran",
            IS: "Iceland",
            IT: "Italy",
            JM: "Jamaica",
            JO: "Jordan",
            JP: "Japan",
            KE: "Kenya",
            KG: "Kyrgyzstan",
            KH: "Cambodia",
            KM: "Comoros",
            KN: "Saint Kitts and Nevis",
            KP: "North Korea",
            KR: "South Korea",
            KW: "Kuwait",
            KY: "Cayman Islands",
            KZ: "Kazakhstan",
            LA: "Laos",
            LB: "Lebanon",
            LC: "Saint Lucia",
            LK: "Sri Lanka",
            LR: "Liberia",
            LS: "Lesotho",
            LT: "Lithuania",
            LU: "Luxembourg",
            LV: "Latvia",
            LY: "Libya",
            MA: "Morocco",
            MD: "Moldova",
            ME: "Montenegro",
            MF: "Saint Martin (French)",
            MG: "Madagascar",
            MH: "Marshall Islands",
            MK: "Macedonia",
            ML: "Mali",
            MM: "Myanmar",
            MN: "Mongolia",
            MP: "Northern Mariana Islands",
            MQ: "Martinique (France)",
            MR: "Mauritania",
            MS: "Montserrat",
            MT: "Malta",
            MU: "Mauritius",
            MV: "Maldives",
            MW: "Malawi",
            MX: "Mexico",
            MY: "Malaysia",
            MZ: "Mozambique",
            NA: "Namibia",
            NC: "New Caledonia",
            NE: "Niger",
            NG: "Nigeria",
            NI: "Nicaragua",
            NL: "Netherlands",
            NO: "Norway",
            NP: "Nepal",
            NR: "Nauru",
            NZ: "New Zealand",
            OM: "Oman",
            PA: "Panama",
            PE: "Peru",
            PF: "French Polynesia",
            PG: "Papua New Guinea",
            PH: "Philippines",
            PK: "Pakistan",
            PL: "Poland",
            PR: "Puerto Rico",
            PS: "Palestine",
            PT: "Portugal",
            PW: "Palau",
            PY: "Paraguay",
            QA: "Qatar",
            RE: "Reunion (France)",
            RO: "Romania",
            RS: "Serbia",
            RU: "Russian Federation",
            RW: "Rwanda",
            SA: "Saudi Arabia",
            SB: "Solomon Islands",
            SC: "Seychelles",
            SD: "Sudan",
            SE: "Sweden",
            SI: "Slovenia",
            SK: "Slovakia",
            SL: "Sierra Leone",
            SN: "Senegal",
            SO: "Somalia",
            SR: "Suriname",
            SS: "South Sudan",
            ST: "São Tomé and Principe",
            SV: "El Salvador",
            SX: "Saint Martin (Dutch)",
            SY: "Syria",
            SZ: "Swaziland",
            TC: "Turks and Caicos Islands",
            TD: "Chad",
            TG: "Togo",
            TH: "Thailand",
            TJ: "Tajikistan",
            TL: "Timor-Leste",
            TM: "Turkmenistan",
            TN: "Tunisia",
            TO: "Tonga",
            TR: "Turkey",
            TT: "Trinidad and Tobago",
            TV: "Tuvalu",
            TW: "Taiwan",
            TZ: "Tanzania",
            UA: "Ukraine",
            UG: "Uganda",
            US: "United States",
            UY: "Uruguay",
            UZ: "Uzbekistan",
            VC: "Saint Vincent and the Grenadines",
            VE: "Venezuela",
            VG: "British Virgin Islands",
            VI: "United States Virgin Islands",
            VN: "Vietnam",
            VU: "Vanuatu",
            WS: "Samoa",
            XK: "Kosovo",
            YE: "Yemen",
            YT: "Mayotte (France)",
            ZA: "South Africa",
            ZM: "Zambia",
            ZW: "Zimbabwe"
        };
        
        // Zoom and pan properties
        this.zoom = 1;
        this.minZoom = 0.5;
        this.maxZoom = 8;
        this.panX = 0;
        this.panY = 0;
        this.isDragging = false;
        this.lastMouseX = 0;
        this.lastMouseY = 0;
        
        // Africa center coordinates (approximate)
        this.africaCenter = { x: 1100, y: 450 };
        
        this.init();
    }

    init() {
        if (!this.container) {
            console.error('World map container not found:', this.containerId);
            return;
        }

        this.processData();
        this.loadSVGMap();
    }

    processData() {
        // Find the maximum value for color scaling
        this.maxValue = Math.max(...Object.values(this.data));
        if (this.maxValue === 0) this.maxValue = 1; // Prevent division by zero
    }

    loadSVGMap() {
        // Load our local world map SVG
        this.loadLocalSVG();
    }

    loadLocalSVG() {
        // Try multiple SVG paths
        const svgPaths = [
            this.getSVGPath(),
            '/wp-content/plugins/plugin/assets/svg/world.svg',
            './assets/svg/world.svg',
            '../svg/world.svg'
        ];
        
        this.tryLoadSVG(svgPaths, 0);
    }

    tryLoadSVG(paths, index) {
        if (index >= paths.length) {
            console.error('All SVG paths failed, creating fallback map');
            this.createFallbackMap();
            return;
        }

        const svgUrl = paths[index];
        console.log(`Trying SVG path ${index + 1}/${paths.length}:`, svgUrl);
        
        fetch(svgUrl)
            .then(response => {
                console.log('SVG fetch response status:', response.status, response.statusText);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.text();
            })
            .then(svgContent => {
                console.log('SVG loaded successfully, content length:', svgContent.length);
                if (svgContent.includes('<svg') && svgContent.includes('</svg>')) {
                    this.processSVGContent(svgContent);
                } else {
                    throw new Error('Invalid SVG content received');
                }
            })
            .catch(error => {
                console.warn(`Failed to load SVG from ${svgUrl}:`, error);
                // Try next path
                this.tryLoadSVG(paths, index + 1);
            });
    }

    createFallbackMap() {
        console.log('Creating fallback map visualization');
        this.container.innerHTML = `
            <div style="
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                height: 400px;
                background: #f8fafc;
                border: 2px dashed #e2e8f0;
                border-radius: 8px;
                color: #64748b;
                text-align: center;
                padding: 40px;
            ">
                <div style="font-size: 48px; margin-bottom: 16px;">🌍</div>
                <h3 style="margin: 0 0 8px 0; color: #374151;">World Map Unavailable</h3>
                <p style="margin: 0 0 16px 0; font-size: 14px;">The interactive map could not be loaded.</p>
                <p style="margin: 0; font-size: 12px; opacity: 0.7;">Country data is still available in the statistics panel.</p>
            </div>
        `;
    }

    getSVGPath() {
        // First try to get from WordPress admin localization
        if (typeof lerAdmin !== 'undefined' && lerAdmin.pluginUrl) {
            const svgPath = lerAdmin.pluginUrl + 'assets/svg/world.svg';
            console.log('SVG path from lerAdmin:', svgPath);
            return svgPath;
        }
        
        // Get the plugin URL for the REAL world SVG file
        const scriptTag = document.querySelector('script[src*="world-map.js"]');
        if (scriptTag) {
            const scriptSrc = scriptTag.src;
            const pluginUrl = scriptSrc.replace('/assets/js/world-map.js', '');
            const svgPath = pluginUrl + '/assets/svg/world.svg';
            console.log('SVG path resolved from script tag:', svgPath);
            return svgPath;
        }
        
        // Multiple fallback paths to try
        const fallbackPaths = [
            '/wp-content/plugins/plugin/assets/svg/world.svg',
            './assets/svg/world.svg',
            '../svg/world.svg'
        ];
        
        console.log('Using fallback SVG paths:', fallbackPaths);
        return fallbackPaths[0]; // Return first fallback for now
    }

    processSVGContent(svgContent) {
        // Parse and modify the SVG content
        const parser = new DOMParser();
        const svgDoc = parser.parseFromString(svgContent, 'image/svg+xml');
        const svgElement = svgDoc.querySelector('svg');
        
        if (!svgElement) {
            console.error('Invalid SVG content');
            this.loadFallbackSVG();
            return;
        }

        // Store original viewBox for zoom calculations
        const viewBox = svgElement.getAttribute('viewBox');
        if (viewBox) {
            const [x, y, width, height] = viewBox.split(' ').map(Number);
            this.originalViewBox = { x, y, width, height };
        } else {
            this.originalViewBox = { x: 0, y: 0, width: 2000, height: 857 };
        }

        // Add our custom classes and attributes
        svgElement.classList.add('ler-world-map-svg');
        svgElement.style.cursor = 'grab';
        
        // Find all country paths and add our data attributes
        const countryPaths = svgElement.querySelectorAll('path[id]');
        console.log(`Found ${countryPaths.length} country paths`);
        
        countryPaths.forEach(path => {
            path.classList.add('ler-world-map-country');
            
            // Get country ID and name from the path
            const countryId = path.getAttribute('id');
            const countryName = path.getAttribute('name') || this.getCountryNameFromId(countryId);
            
            if (countryName) {
                path.setAttribute('data-country', countryName);
                console.log(`Mapped ${countryId} to ${countryName}`);
            }
        });

        // Add our custom styles to override the default SimpleMaps styles
        const existingStyle = svgElement.querySelector('style');
        if (existingStyle) {
            existingStyle.remove();
        }
        
        const style = svgDoc.createElement('style');
        style.textContent = `
            .ler-world-map-country {
                stroke: #ffffff;
                stroke-width: 0.5;
                cursor: pointer;
                transition: all 0.3s ease;
                fill: #f1f5f9;
            }
            .ler-world-map-country:hover {
                stroke-width: 2;
                stroke: #333;
            }
            .ler-world-map-country-label {
                font-family: Arial, sans-serif;
                font-size: 12px;
                font-weight: bold;
                text-anchor: middle;
                pointer-events: none;
                fill: #333;
                text-shadow: 1px 1px 1px rgba(255,255,255,0.8);
            }
            .ler-world-map-zoom-controls {
                position: absolute;
                top: 10px;
                right: 10px;
                display: flex;
                flex-direction: column;
                gap: 5px;
                z-index: 100;
            }
            .ler-world-map-zoom-btn {
                width: 40px;
                height: 40px;
                border: none;
                background: rgba(255,255,255,0.9);
                border-radius: 4px;
                cursor: pointer;
                font-size: 18px;
                font-weight: bold;
                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                transition: all 0.2s;
            }
            .ler-world-map-zoom-btn:hover {
                background: white;
                transform: scale(1.1);
            }
            .ler-world-map-center-africa-btn {
                width: 120px;
                height: 30px;
                font-size: 12px;
                font-weight: normal;
            }
        `;
        svgElement.appendChild(style);

        // Insert the processed SVG into our container
        this.container.innerHTML = '';
        this.container.appendChild(svgElement);
        
        // Add zoom controls
        this.addZoomControls();
        
        // Center on Africa initially
        this.centerOnAfrica();
        
        this.addTooltip();
        this.colorizeCountries();
        this.addEventListeners();
        this.addCountryLabels();
        
        // Add legend below the map (after the container)
        this.addLegendBelowMap();
    }

    getCountryNameFromId(countryId) {
        // This method should not pre-define countries
        // Instead, it should return the name attribute from the SVG or null
        // The actual country data comes from BuddyBoss x-profile
        return null; // Let the name attribute from SVG handle this
    }

    addTooltip() {
        const tooltip = document.createElement('div');
        tooltip.className = 'ler-world-map-tooltip';
        tooltip.style.display = 'none';
        document.body.appendChild(tooltip);
        this.tooltip = tooltip;
    }

    colorizeCountries() {
        const countries = this.container.querySelectorAll('.ler-world-map-country');
        
        countries.forEach(country => {
            const svgCountryName = country.getAttribute('data-country');
            if (svgCountryName) {
                const matchedData = this.findMatchingCountryData(svgCountryName);
                const color = this.getColorForValue(matchedData.count);
                
                country.style.fill = color;
                
                if (matchedData.count > 0) {
                    console.log(`Colored ${svgCountryName} -> ${matchedData.name}: ${matchedData.count} learners`);
                }
            }
        });
    }

    getCountryValue(countryName) {
        // Direct lookup from BuddyBoss data - no mapping needed
        // The country names in this.data should match exactly what's in BuddyBoss x-profile
        return this.data[countryName] || 0;
    }

    // Helper method to match SVG country names with BuddyBoss data
    findMatchingCountryData(svgCountryName) {
        // First try exact match
        if (this.data[svgCountryName]) {
            return { name: svgCountryName, count: this.data[svgCountryName] };
        }
        
        // Try case-insensitive match
        const dataKeys = Object.keys(this.data);
        const exactMatch = dataKeys.find(key => 
            key.toLowerCase() === svgCountryName.toLowerCase()
        );
        
        if (exactMatch) {
            return { name: exactMatch, count: this.data[exactMatch] };
        }
        
        // Try partial matches for common variations
        const partialMatch = dataKeys.find(key => {
            const keyLower = key.toLowerCase();
            const svgLower = svgCountryName.toLowerCase();
            
            // Handle common country name variations
            if (keyLower.includes(svgLower) || svgLower.includes(keyLower)) {
                return true;
            }
            
            // Handle specific cases like "United States" vs "United States of America"
            if ((keyLower.includes('united states') && svgLower.includes('america')) ||
                (keyLower.includes('america') && svgLower.includes('united states'))) {
                return true;
            }
            
            return false;
        });
        
        if (partialMatch) {
            return { name: partialMatch, count: this.data[partialMatch] };
        }
        
        return { name: svgCountryName, count: 0 };
    }

    getColorForValue(value) {
        if (value === 0) return this.colors.noData;
        
        // Calculate color intensity based on value
        const intensity = value / this.maxValue;
        
        // Interpolate between min and max colors
        const r = Math.round(227 + (25 - 227) * intensity);
        const g = Math.round(242 + (118 - 242) * intensity);
        const b = Math.round(253 + (210 - 253) * intensity);
        
        return `rgb(${r}, ${g}, ${b})`;
    }

    addZoomControls() {
        const controls = document.createElement('div');
        controls.className = 'ler-world-map-zoom-controls';
        controls.innerHTML = `
            <button class="ler-world-map-zoom-btn" id="zoom-in" title="Zoom In">+</button>
            <button class="ler-world-map-zoom-btn" id="zoom-out" title="Zoom Out">−</button>
            <button class="ler-world-map-zoom-btn ler-world-map-center-africa-btn" id="center-africa" title="Center on Africa">🌍 Africa</button>
        `;
        
        this.container.style.position = 'relative';
        this.container.appendChild(controls);
        
        // Add event listeners for zoom controls
        document.getElementById('zoom-in').addEventListener('click', () => this.zoomIn());
        document.getElementById('zoom-out').addEventListener('click', () => this.zoomOut());
        document.getElementById('center-africa').addEventListener('click', () => this.centerOnAfrica());
    }

    zoomIn() {
        if (this.zoom < this.maxZoom) {
            this.zoom = Math.min(this.zoom * 1.5, this.maxZoom);
            this.updateViewBox();
        }
    }

    zoomOut() {
        if (this.zoom > this.minZoom) {
            this.zoom = Math.max(this.zoom / 1.5, this.minZoom);
            this.updateViewBox();
        }
    }

    centerOnAfrica() {
        // Reset to Africa center with moderate zoom
        this.zoom = 2;
        this.panX = -300; // Shift to center Africa
        this.panY = -100;
        this.updateViewBox();
    }

    updateViewBox() {
        const svg = this.container.querySelector('svg');
        if (!svg || !this.originalViewBox) return;
        
        const { x, y, width, height } = this.originalViewBox;
        
        // Calculate new viewBox based on zoom and pan
        const newWidth = width / this.zoom;
        const newHeight = height / this.zoom;
        const newX = x + this.panX + (width - newWidth) / 2;
        const newY = y + this.panY + (height - newHeight) / 2;
        
        svg.setAttribute('viewBox', `${newX} ${newY} ${newWidth} ${newHeight}`);
        
        // Update label visibility based on zoom level
        this.updateLabelVisibility();
    }

    updateLabelVisibility() {
        const svg = this.container.querySelector('svg');
        if (!svg) return;
        
        const labels = svg.querySelectorAll('.ler-world-map-country-label');
        
        // Show labels only when zoomed in enough (zoom level > 1.5)
        const showLabels = this.zoom > 1.5;
        
        labels.forEach(label => {
            label.style.opacity = showLabels ? '1' : '0';
        });
    }

    addCountryLabels() {
        const svg = this.container.querySelector('svg');
        if (!svg) return;
        
        const countries = svg.querySelectorAll('.ler-world-map-country[data-country]');
        
        countries.forEach(countryPath => {
            const svgCountryName = countryPath.getAttribute('data-country');
            const matchedData = this.findMatchingCountryData(svgCountryName);
            
            // Only add labels for countries with learners
            if (matchedData.count > 0) {
                const bbox = countryPath.getBBox();
                const centerX = bbox.x + bbox.width / 2;
                const centerY = bbox.y + bbox.height / 2;
                
                // Create label group
                const labelGroup = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                labelGroup.classList.add('ler-world-map-country-label-group');
                labelGroup.style.opacity = '0'; // Initially hidden
                
                // Country name label (use the BuddyBoss data name)
                const nameLabel = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                nameLabel.classList.add('ler-world-map-country-label');
                nameLabel.setAttribute('x', centerX);
                nameLabel.setAttribute('y', centerY - 8);
                nameLabel.textContent = matchedData.name;
                
                // Learner count label
                const countLabel = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                countLabel.classList.add('ler-world-map-country-label');
                countLabel.setAttribute('x', centerX);
                countLabel.setAttribute('y', centerY + 8);
                countLabel.textContent = `${matchedData.count} learners`;
                countLabel.style.fontSize = '10px';
                countLabel.style.fill = '#666';
                
                labelGroup.appendChild(nameLabel);
                labelGroup.appendChild(countLabel);
                svg.appendChild(labelGroup);
                
                console.log(`Added label for ${svgCountryName} -> ${matchedData.name}: ${matchedData.count} learners`);
            }
        });
    }

    addEventListeners() {
        const svg = this.container.querySelector('svg');
        const countries = this.container.querySelectorAll('.ler-world-map-country');
        
        // Country hover events
        countries.forEach(country => {
            country.addEventListener('mouseenter', (e) => {
                this.showTooltip(e);
            });
            
            country.addEventListener('mouseleave', () => {
                this.hideTooltip();
            });
            
            country.addEventListener('mousemove', (e) => {
                this.updateTooltipPosition(e);
            });
        });
        
        // Zoom and pan events
        if (svg) {
            // Mouse wheel zoom
            svg.addEventListener('wheel', (e) => {
                e.preventDefault();
                const rect = svg.getBoundingClientRect();
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;
                
                if (e.deltaY < 0) {
                    this.zoomIn();
                } else {
                    this.zoomOut();
                }
            });
            
            // Mouse drag pan
            svg.addEventListener('mousedown', (e) => {
                this.isDragging = true;
                this.lastMouseX = e.clientX;
                this.lastMouseY = e.clientY;
                svg.style.cursor = 'grabbing';
                e.preventDefault();
            });
            
            document.addEventListener('mousemove', (e) => {
                if (this.isDragging) {
                    const deltaX = e.clientX - this.lastMouseX;
                    const deltaY = e.clientY - this.lastMouseY;
                    
                    // Adjust pan based on zoom level
                    this.panX += deltaX / this.zoom;
                    this.panY += deltaY / this.zoom;
                    
                    this.updateViewBox();
                    
                    this.lastMouseX = e.clientX;
                    this.lastMouseY = e.clientY;
                }
            });
            
            document.addEventListener('mouseup', () => {
                if (this.isDragging) {
                    this.isDragging = false;
                    svg.style.cursor = 'grab';
                }
            });
            
            // Touch events for mobile
            svg.addEventListener('touchstart', (e) => {
                if (e.touches.length === 1) {
                    this.isDragging = true;
                    this.lastMouseX = e.touches[0].clientX;
                    this.lastMouseY = e.touches[0].clientY;
                    e.preventDefault();
                }
            });
            
            svg.addEventListener('touchmove', (e) => {
                if (this.isDragging && e.touches.length === 1) {
                    const deltaX = e.touches[0].clientX - this.lastMouseX;
                    const deltaY = e.touches[0].clientY - this.lastMouseY;
                    
                    this.panX += deltaX / this.zoom;
                    this.panY += deltaY / this.zoom;
                    
                    this.updateViewBox();
                    
                    this.lastMouseX = e.touches[0].clientX;
                    this.lastMouseY = e.touches[0].clientY;
                    e.preventDefault();
                }
            });
            
            svg.addEventListener('touchend', () => {
                this.isDragging = false;
            });
        }
    }

    showTooltip(event) {
        const country = event.target;
        const svgCountryName = country.getAttribute('data-country');
        
        if (svgCountryName) {
            const matchedData = this.findMatchingCountryData(svgCountryName);
            
            if (matchedData.count > 0) {
                const percentage = ((matchedData.count / this.getTotalLearners()) * 100).toFixed(1);
                this.tooltip.innerHTML = `
                    <strong>${matchedData.name}</strong><br>
                    ${matchedData.count} learners (${percentage}%)
                `;
            } else {
                this.tooltip.innerHTML = `
                    <strong>${svgCountryName}</strong><br>
                    No learners registered
                `;
            }
            
            this.tooltip.style.display = 'block';
            this.updateTooltipPosition(event);
        }
    }

    hideTooltip() {
        this.tooltip.style.display = 'none';
    }

    updateTooltipPosition(event) {
        this.tooltip.style.left = (event.pageX + 10) + 'px';
        this.tooltip.style.top = (event.pageY - 10) + 'px';
    }

    getTotalLearners() {
        return Object.values(this.data).reduce((sum, value) => sum + value, 0);
    }

    updateData(newData) {
        this.data = newData;
        this.processData();
        this.colorizeCountries();
    }

    createLegend() {
        const legend = document.createElement('div');
        legend.className = 'ler-world-map-legend';
        
        const legendContent = `
            <div class="ler-world-map-legend-title">Learners per Country</div>
            <div class="ler-world-map-legend-scale">
                <div class="ler-world-map-legend-item">
                    <span class="ler-world-map-legend-dot no-data"></span>
                    <span class="ler-world-map-legend-label">No data</span>
                </div>
                <div class="ler-world-map-legend-item">
                    <span class="ler-world-map-legend-dot low"></span>
                    <span class="ler-world-map-legend-label">Low</span>
                </div>
                <div class="ler-world-map-legend-item">
                    <span class="ler-world-map-legend-dot high"></span>
                    <span class="ler-world-map-legend-label">High</span>
                </div>
            </div>
        `;
        
        legend.innerHTML = legendContent;
        return legend;
    }

    addLegendBelowMap() {
        // Create legend and add it inside the map container (overlaying)
        const legend = this.createLegend();
        
        // Insert the legend inside the map container (overlaying the map)
        this.container.appendChild(legend);
        
        console.log('Legend added to map container');
    }
}

// Initialize world map when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.LERWorldMap === 'undefined') {
        window.LERWorldMap = LERWorldMap;
    }
});
