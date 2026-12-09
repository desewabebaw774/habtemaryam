# Habtemaryam Abebaw — Personal Portfolio

A responsive dark-themed portfolio built with HTML, CSS and JavaScript. No framework or paid hosting is required.

## Before publishing

1. Add your portrait photo in `assets/` and name it **profile-photo.jpg**. Until then, the designed placeholder image is shown.
2. In `index.html`, replace `YOUR_EMAIL@example.com` with your real email address.
3. Replace `YOUR_GITHUB_USERNAME` and `YOUR_LINKEDIN_USERNAME` in the footer with your actual profile links. Remove LinkedIn if you do not use it.
4. Replace the three clearly labelled sample project cards with your real projects, screenshots and links.
5. A CV file is not included. If you want a CV download, add your PDF to `assets/` and create a link to it.

## Test on Windows

Open PowerShell in this project folder and run:

```powershell
py -m http.server 5500
```

Open **http://localhost:5500** in your browser. Press `Ctrl + C` in PowerShell to stop the server.

## Publish free with GitHub Pages

1. Create a public GitHub repository named exactly `YOUR_GITHUB_USERNAME.github.io` (replace the placeholder with your GitHub username).
2. Open PowerShell in this project folder and run these commands. Replace the remote URL with your own repository URL:

```powershell
git init
git add .
git commit -m "Create personal portfolio website"
git branch -M main
git remote add origin https://github.com/YOUR_GITHUB_USERNAME/YOUR_GITHUB_USERNAME.github.io.git
git push -u origin main
```

3. In the GitHub repository, open **Settings → Pages**.
4. Under **Build and deployment**, choose **Deploy from a branch**.
5. Select branch **main** and folder **/(root)**, then click **Save**.
6. When deployment finishes, visit `https://YOUR_GITHUB_USERNAME.github.io/`.

## Important notes

- This is a static website and does not need Node.js, PHP or a database.
- The contact button uses `mailto:`. It opens the visitor's email app; it does not submit to a server.
- GitHub Pages can host public repositories for free, subject to GitHub's current plan and usage rules.
- Do not publish private phone numbers, home addresses, passwords or other sensitive information.
