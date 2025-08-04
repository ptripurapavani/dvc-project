<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CPS Embedded Solutions - CEO</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
            .header-info {
    margin-top: 10px;  /* push heading down below eye/share icons */
}

      body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 10px;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 12px;
    font-size: 22px;
    color: #aaa;
    cursor: pointer;
}


      .card-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    max-width: 350px;
    width: 100%;
    padding: 10px 10px 15px;
    text-align: center;
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out;
}

        .card-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .visitor-counter {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    color: #666;
    font-size: 13px;
    margin-bottom: 8px;
}
        .eye-icon {
            width: 14px;
            height: 14px;
            fill: #666;
        }

        .share-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            background: #f0f0f0;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .share-btn:hover {
            background: #e0e0e0;
            transform: scale(1.1);
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            line-height: 1.2;
        }

      .designation {
    font-size: 15px;
    color: #666;
    margin-bottom: 15px;
    font-weight: 500;
}
       .save-contact-btn {
    background: #fff;
    border: 2px solid #333;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 15px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

        .save-contact-btn:hover {
            background: #333;
            color: #fff;
            transform: translateY(-2px);
        }

     .whatsapp-buttons {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-bottom: 10px;
}

        .whatsapp-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #25D366;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
        }

 .contact-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);  /* 4 items per row */
  gap: 10px;                              /* less gap between items */
  margin: 0 auto;
  padding: 10px 0;
  max-width: 330px;                       /* control grid width */
}

.contact-item {
  background: #000;
  color: #fff;
  width: 65px;      /* reduced from 80px */
  height: 65px;     /* reduced from 80px */
  border-radius: 50%;
  text-decoration: none;
  transition: all 0.3s ease;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  margin: 0 auto;
  text-align: center;
}



      .contact-item:hover {
  background: #333;
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}
 .contact-icon {
    width: 18px;
    height: 18px;
    fill: #fff;
    margin-bottom: 4px;
}
.contact-label {
    font-size: 9px;
    font-weight: 500;
    text-transform: capitalize;
    line-height: 1;
}

        .qr-section {
            margin-top: 15px;
        }

       .qr-code {
    width: 100px;
    height: 100px;
    margin: 0 auto 10px;
    background: #f0f0f0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #666;
    border: 2px solid #ddd;
}


      .qr-text {
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
}

        .footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 12px;
            color: #999;
        }

        .footer img {
            height: 20px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .card-container {
                margin: 10px;
                padding: 25px;
            }
            
            .company-name {
                font-size: 20px;
            }
            
            .contact-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            
            .contact-item {
                padding: 12px;
                min-height: 70px;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-container {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>

    
    <div class="card-container">
        <div class="visitor-counter">
            <svg class="eye-icon" viewBox="0 0 24 24">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
            <span id="visitorCount">0</span>
        </div>

       



        <button class="share-btn" onclick="shareCard()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
                <polyline points="16,6 12,2 8,6"/>
                <line x1="12" y1="2" x2="12" y2="15"/>
            </svg>
        </button>

       <div class="header-info">
  <h1 class="company-name">CPS Embedded Solutions Company</h1>
  <p class="designation">CEO</p>
</div>


        <button class="save-contact-btn" onclick="saveContact()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
            </svg>
            Save Contact
        </button>

        <div class="whatsapp-buttons">
            <button class="whatsapp-btn" onclick="openWhatsApp('message')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.525 3.688"/>
                </svg>
            </button>
            <button class="whatsapp-btn" onclick="openWhatsApp('call')">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
            </button>
        </div>

        <div class="contact-grid">
            <a href="tel:+91 85199 91947" class="contact-item" onclick="trackClick('call')">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <span class="contact-label">Call</span>
            </a>

            <a href="tel:+91 85199 91947" class="contact-item" onclick="trackClick('alt_call')">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <span class="contact-label">Alt. Number</span>
            </a>

            <a href="mailto:appdesign.cps@gmail.com" class="contact-item" onclick="trackClick('email')">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.89 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                <span class="contact-label">Email</span>
            </a>

            <a href="http://embeddedelectronics.in" class="contact-item" target="_blank" onclick="trackClick('website')">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                </svg>
                <span class="contact-label">Website</span>
            </a>

            <a href="#" class="contact-item" onclick="showLocation()">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                <span class="contact-label">Location</span>
            </a>

            <a href="#" class="contact-item" onclick="showAbout()">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                <span class="contact-label">About</span>
            </a>

            <a href="#" class="contact-item" onclick="showGallery()">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
                <span class="contact-label">Gallery</span>
            </a>

            <a href="#" class="contact-item" onclick="showPayment()">
                <svg class="contact-icon" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                </svg>
                <span class="contact-label">Reference</span>
            </a>
        </div>
 

        <div class="qr-section">
            <div class="qr-code" id="qrCode">
                QR Code will be generated here
            </div>
            <p class="qr-text">Scan QR to visit card</p>
        </div>
        
       <div id="gallerySection" style="display: none; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; color: #333;">Gallery</h3>
    <div id="galleryGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; padding: 10px;">
   </div>
</div>

   <div id="aboutSection" style="display: none; margin-top: 20px;">
  <h3 style="margin-bottom: 10px; color: #333;">About Us</h3>
  <p style="color: black; font-size: 10px; line-height: 1.5; font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">
    At CPS Embedded Solutions, we specialize in delivering comprehensive electronic product development services. Our expertise encompasses:

- Electronic Product Design: Tailored design solutions for innovative products
- Embedded Projects: Customized embedded systems development for diverse applications
- Idea to Product Implementation: Transforming concepts into tangible products
- Training and Development: Expert training in Embedded Systems, PCB Design, and Digital Marketing
- Internships: Hands-on experience for students and professionals in respective fields

For further information on our services and solutions, please don't hesitate to contact us.
  </p> 
</div>

<div id="developerInfo" style="display:none; padding: 10px; font-size: 11px; background: rgba(128, 128, 128, 0.422); border: 1px solid black; margin-top: 10px; text-align: center; line-height: 1.5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
  <p>Developed by TripuraPavani Perni</p>
  <p>Email: ptripurapavani@gmail.com</p>
  <p>Contact: 9014627575</p>
</div>



        <div class="footer">
            <span>POWERED BY</span>
<span onclick="showDeveloperInfo()" style="cursor: pointer; background: #333; color: white; padding: 2px 8px; border-radius: 4px; font-weight: bold  ;">CPS</span>

        </div>
    </div>

    <script>
        // Initialize visitor counter
        let visitorCount = parseInt(localStorage.getItem('visitorCount') || '0');
        visitorCount++;
        localStorage.setItem('visitorCount', visitorCount.toString());
        document.getElementById('visitorCount').textContent = visitorCount;

        // Generate QR Code (simple implementation)
        function generateQRCode() {
            const qrData = window.location.href;
            const qrCodeDiv = document.getElementById('qrCode');
            
            // Using a simple QR code service
            const qrCodeURL = `https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=${encodeURIComponent(qrData)}`;
            qrCodeDiv.innerHTML = `<img src="${qrCodeURL}" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">`;
        }

        // Functions for different actions
        function saveContact() {
            const contact = window.contactData || {};
            
    // Encode address for Google Maps URL
    const mapsURL = `https://www.google.com/maps/place/17%C2%B026'22.2%22N+78%C2%B029'09.7%22E/@17.4394851,78.4834408,17z/data=!3m1!4b1!4m4!3m3!8m2!3d17.4394851!4d78.4860157`;

            const vCard = `BEGIN:VCARD
VERSION:3.0
FN:${contact.company || 'CPS Embedded Solutions Company'} - ${contact.designation || 'CEO'}
ORG:${contact.company || 'CPS Embedded Solutions Company'}
TITLE:${contact.designation || 'CEO'}
TEL:${contact.phone || '85199 91947'}
EMAIL:${contact.email || 'appdesign.cps@gmail.com'}
URL:${contact.website || 'http://embeddedelectronics.in'}
ADR;TYPE=home:;;${contact.address || '1-8-144/152, PG Road, Ramgopalpet, Secunderabad, Hyderabad, Telangana, 500003'};;;;
NOTE:Google Maps:\n${mapsURL}

END:VCARD`;

            const blob = new Blob([vCard], { type: 'text/vcard' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${(contact.company || 'CPS').replace(/\s+/g, '_')}_Contact.vcf`;
            a.click();
            window.URL.revokeObjectURL(url);
            
            trackClick('save_contact');
        }

        function shareCard() {
            trackClick('share');
            
            if (navigator.share) {
                navigator.share({
                    title: `${window.contactData?.company || 'CPS Embedded Solutions Company'} - ${window.contactData?.designation || 'CEO'}`,
                    text: `Connect with ${window.contactData?.company || 'CPS Embedded Solutions Company'}`,
                    url: window.location.href
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                const url = window.location.href;
                navigator.clipboard.writeText(url).then(() => {
                    alert('Card URL copied to clipboard!');
                });
            }
        }

        function openWhatsApp(type) {
            const contact = window.contactData || {};
            const phone = contact.whatsapp || contact.phone || '+1234567890';
            const message = type === 'message' ? 
                'Hello! I found your digital visiting card.' : 
                'I would like to call you regarding your services.';
            
            const whatsappURL = `https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(message)}`;
            window.open(whatsappURL, '_blank');
            
            trackClick(type === 'message' ? 'whatsapp_message' : 'whatsapp_call');
        }

       function showLocation() {
    const address = "1-8-144/152, PG Road, Ramgopalpet, Secunderabad, Hyderabad, Telangana, 500003";
    const mapUrl = `https://www.google.com/maps/place/17%C2%B026'22.2%22N+78%C2%B029'09.7%22E/@17.4394851,78.4834408,17z/data=!3m1!4b1!4m4!3m3!8m2!3d17.4394851!4d78.4860157?entry=ttu&g_ep=EgoyMDI1MDcwOS4wIKXMDSoASAFQAw%3D%3D`;
    window.open(mapUrl, '_blank');
    trackClick('location');
}


     function showAbout() {
  
  const aboutSection = document.getElementById("aboutSection");
  // Toggle About section
  aboutSection.style.display = (aboutSection.style.display === "block") ? "none" : "block";

  trackClick('about');
}


    function showGallery() {
    const gallerySection = document.getElementById("gallerySection");
    const galleryGrid = document.getElementById("galleryGrid");

    // Toggle visibility
    if (gallerySection.style.display === 'block') {
        gallerySection.style.display = 'none';
        return; // Exit if hiding
    }

    gallerySection.style.display = 'block';
    galleryGrid.innerHTML = ''; // Clear previous images

    const imageList = ['img1.jpg', 'img2.jpg', 'img3.jpg', 'img4.jpg', 'img5.jpg', 'img6.jpg', 'img7.jpg', 'img8.jpg'];

    imageList.forEach(img => {
        const imgElement = document.createElement('img');
        imgElement.src = `images/${img}`;
        imgElement.alt = "Gallery Image";
        imgElement.style.width = "100%";
        imgElement.style.borderRadius = "8px";
        imgElement.style.boxShadow = "0 2px 8px rgba(0,0,0,0.1)";
        galleryGrid.appendChild(imgElement);
    });

    trackClick('gallery');
}



      function showPayment() {
    const url = window.location.href;
    const message = `Hi, please find our Digital Visiting Card:\n\n${url}`;

    const whatsappURL = `https://wa.me/?text=${encodeURIComponent(message)}`;
    window.open(whatsappURL, '_blank');

    trackClick('share_dvc_link');
}
function showDeveloperInfo() {
  const infoBox = document.getElementById("developerInfo");
  infoBox.style.display = infoBox.style.display === "none" ? "block" : "none";
}


        // Load contact information from backend
        async function loadContactInfo() {
            try {
                const response = await fetch('admin_backend.php?action=get_contact_info');
                const data = await response.json();
                
                if (data.success && data.contact) {
                    const contact = data.contact;
                    
                    // Update contact information on the card
                    document.querySelector('.company-name').textContent = contact.company || 'CPS Embedded Solutions Company';
                    document.querySelector('.designation').textContent = contact.designation || 'CEO';
                    
                    // Update contact links
                    const phoneLinks = document.querySelectorAll('a[href^="tel:"]');
                    if (phoneLinks.length > 0) {
                        phoneLinks[0].href = `tel:${contact.phone || '+1234567890'}`;
                        if (phoneLinks[1]) {
                            phoneLinks[1].href = `tel:${contact.alt_phone || contact.phone || '+1234567890'}`;
                        }
                    }
                    
                    const emailLink = document.querySelector('a[href^="mailto:"]');
                    if (emailLink) {
                        emailLink.href = `mailto:${contact.email || 'ceo@cpsembedded.com'}`;
                    }
                    
                    const websiteLink = document.querySelector('a[href^="https://"]');
                    if (websiteLink) {
                        websiteLink.href = contact.website || 'https://cpsembedded.com';
                    }
                    
                    // Store contact data globally for other functions
                    window.contactData = contact;
                }
            } catch (error) {
                console.error('Error loading contact info:', error);
                // Use default values if API fails
            }
        }

        // Track visits (send to backend)
        function trackVisit() {
            fetch('admin_backend.php?action=track_visit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    timestamp: new Date().toISOString(),
                    userAgent: navigator.userAgent,
                    referrer: document.referrer
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.total_visits) {
                    document.getElementById('visitorCount').textContent = data.total_visits;
                }
            })
            .catch(error => console.log('Tracking error:', error));
        }

        // Track contact method clicks
        function trackClick(clickType) {
            fetch('admin_backend.php?action=track_click', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    click_type: clickType
                })
            }).catch(error => console.log('Click tracking error:', error));
        }

        // Initialize when page loads
        window.addEventListener('load', function() {
            loadContactInfo();
            generateQRCode();
            trackVisit();
        });
    </script>
</body>
</html>