  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <style>
      :root {
          --header-height: 60px;
          --sidebar-width: 300px;
      }

      .top-header {
          position: fixed;
          top: 0;
          left: 0;
          right: 0;
          height: var(--header-height);
          background: #ffffff;
          border-bottom: 1px solid #e5e7eb;
          box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
          z-index: 1030;
      }

      .wrapper {
          display: flex;
          min-height: 100vh;
          padding-top: var(--header-height);
      }

      .main-content {
          flex: 1;
          padding: 20px;
          margin-left: var(--sidebar-width);
          transition: margin-left 0.3s;
      }

      .main-content.expanded {
          margin-left: 0;
      }

      .sidebar {
          width: var(--sidebar-width);
          background: #ffffff;
          border-right: 1px solid #e5e7eb;
          height: calc(100vh - var(--header-height));
          position: fixed;
          top: var(--header-height);
          left: 0;
          transition: transform 0.3s;
          box-shadow: 5px 0 15px rgba(0, 0, 0, 0.05);
          overflow-y: auto;
          z-index: 1020;
      }

      .sidebar.collapsed {
          transform: translateX(-100%);
      }

      /* .toggle-btn {
          position: fixed;
          left: 310px;
          top: 20px;
          z-index: 1000;
          transition: left 0.3s;
      } */

      /* .toggle-btn.collapsed {
          left: 20px;
      } */

      .nav-link {
          color: #4b5563;
          padding: 0.75rem 1.25rem;
          transition: all 0.2s;
      }

      .nav-link:hover {
          background: #f3f4f6;
          color: #1f2937;
      }

      .nav-link.active {
          background: #e5e7eb;
          color: #1f2937;
          font-weight: 500;
      }

      .sidebar-header {
          border-bottom: 1px solid #e5e7eb;
      }

      .notification-badge {
          background: #ef4444;
          color: white;
          padding: 0.25rem 0.5rem;
          border-radius: 9999px;
          font-size: 0.75rem;
      }

      .user-status {
          width: 10px;
          height: 10px;
          background: #10b981;
          border-radius: 50%;
          display: inline-block;
          margin-right: 5px;
      }

      @media (max-width: 992px) {
          .sidebar {
              width: 100%;
          }

          .main-content {
              margin-left: 0;
          }
      }

      p {
          margin: 0;
          padding: 0;
      }

      body {
          background-color: #f5efe6
      }

      .hover-link {
          text-decoration: none;
      }

      .hover-link:hover {
          text-decoration: underline;
          background-color: yellow
      }

      .articles-subtext {
          font-size: 13px;
      }

      .author-padding {
          padding-right: 10px
      }

      .gap-200 {
          gap: 200px
      }

      @media (min-width: 992px) {
          .header-articles {
              font-size: 75px;
              line-height: 1.1;
          }

          .subhead-articles {
              font-size: 19px;
          }
      }

      @media (max-width: 991px) {
          .header-articles {
              font-size: 45px;
              line-height: 1.2;
          }

          .subhead-articles {
              font-size: 15px;
          }
      }

      @media (max-width: 575px) {
          .header-articles {
              font-size: 32px;
          }

          .subhead-articles {
              font-size: 13px;
          }
      }

      /* Fonts */

      .redaction-35-regular {
          font-family: "Redaction 35", serif;
          font-weight: 400;
          font-style: normal;
      }

      .redaction-35-bold {
          font-family: "Redaction 35", serif;
          font-weight: 700;
          font-style: normal;
      }

      .redaction-35-regular-italic {
          font-family: "Redaction 35", serif;
          font-weight: 400;
          font-style: italic;
      }

      .archivo-black-regular {
          font-family: "Archivo Black", sans-serif;
          font-weight: 400;
          font-style: normal;
      }

      .fjalla-one-regular {
          font-family: "Fjalla One", sans-serif;
          font-weight: 400;
          font-style: normal;
      }

      .anton-regular {
          font-family: "Anton", sans-serif;
          font-weight: 400;
          font-style: normal;
      }
  </style>
