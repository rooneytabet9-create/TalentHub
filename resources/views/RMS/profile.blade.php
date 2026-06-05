<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TalentHub RMS | My CV</title>
  <link rel="stylesheet" href="/css/styles.css" />
</head>
<body>
  <div class="page shell" data-page="profile">
    @include('RMS.includes.header')

    <main class="module-shell">
      <section class="module-header">
        <div>
          <span class="eyebrow">Developer CV</span>
          <h1>Build Your Developer Profile</h1>
          <p>Share your experience, skills, and CV details so companies can discover your profile.</p>
        </div>
      </section>

      <section class="panel-card">
        <form method="POST" action="{{ route('profile.update') }}" class="form-layout">
          @csrf

          <div class="form-group">
            <label for="headline">Headline</label>
            <input id="headline" name="headline" type="text" value="{{ old('headline', $profile->headline) }}" placeholder="Experienced Backend Developer" />
          </div>

          <div class="form-group">
            <label for="summary">Professional Summary</label>
            <textarea id="summary" name="summary" rows="5" placeholder="Briefly describe your experience and career goals.">{{ old('summary', $profile->summary) }}</textarea>
          </div>

          <div class="form-group">
            <label for="skills">Skills</label>
            <textarea id="skills" name="skills" rows="3" placeholder="List languages, frameworks, and tools.">{{ old('skills', $profile->skills) }}</textarea>
          </div>

          <div class="form-group">
            <label for="experience">Experience</label>
            <textarea id="experience" name="experience" rows="5" placeholder="Describe your past roles and achievements.">{{ old('experience', $profile->experience) }}</textarea>
          </div>

          <div class="form-group">
            <label for="education">Education</label>
            <textarea id="education" name="education" rows="3" placeholder="Summarize your education and certifications.">{{ old('education', $profile->education) }}</textarea>
          </div>

          <div class="form-group">
            <label for="portfolio_url">Portfolio URL</label>
            <input id="portfolio_url" name="portfolio_url" type="url" value="{{ old('portfolio_url', $profile->portfolio_url) }}" placeholder="https://portfolio.example.com" />
          </div>

          <div class="form-group">
            <label for="resume_text">Resume Details</label>
            <textarea id="resume_text" name="resume_text" rows="6" placeholder="Paste your key CV details here.">{{ old('resume_text', $profile->resume_text) }}</textarea>
          </div>

          <button type="submit" class="button button-primary">Save CV Profile</button>
        </form>
      </section>
    </main>
  </div>
</body>
</html> -->
