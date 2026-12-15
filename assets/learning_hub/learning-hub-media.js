function baseurl(){
    var base = window.location;

    if(base.host=='localhost'){
        return "https://" + base.host + "/audit_it/";
    }else{
        return "https://" + base.host + "/";
    }
}

// Use page-relative image paths or absolute image URLs.
// Video links can be YouTube watch/share URLs, Vimeo URLs (vimeo.com/ID or
// player.vimeo.com/video/ID) or direct video files such as MP4.
window.PIRBLearningMedia = {
  psan: {
    image: baseurl()+'assets/learning_hub/assets/psan-course-plc.png',
    imageAlt: 'Understanding and Applying the PSAN – plumber holding a tablet beside a PSAN document',
    imageFit: 'banner', // wide banner: show the whole image instead of cropping it
    defaultVideo: 'https://www.youtube.com/watch?v=1FYzcmleZ5U',
    // Add individual URLs here as they become available. Empty entries use defaultVideo.
    moduleVideos: {
      'block-1': 'https://player.vimeo.com/video/1247908773', // Welcome to the PSAN Course
      'block-2': 'https://player.vimeo.com/video/1247963845', // Why Professional Disclosure Matters
      'block-3': 'https://player.vimeo.com/video/1248260839', // Understanding Your Professional Responsibilities
      'block-4': 'https://player.vimeo.com/video/1248263073', // From NCN to PSAN
      'block-5': 'https://player.vimeo.com/video/1248372171', // Understanding the PSAN
      'block-6': 'https://player.vimeo.com/video/1248453943', // PSAN and Insurance Work
      'block-7': 'https://player.vimeo.com/video/1248355144', // Having the Conversation with Your Client
      'block-9': 'https://player.vimeo.com/video/1248391416', // Course recap
    },
  },
  artisan: {
    image: baseurl()+'assets/learning_hub/assets/artisan-november-2026.png',
    imageAlt: 'The Artisan, Issue 028, November 2026 magazine cover',
  },
};
