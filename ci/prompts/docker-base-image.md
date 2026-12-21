Read Dockerfile and README.md to identify the base image and its upstream
GitHub repository. Open the repository’s public `/releases/latest` page to
find the latest stable tag. Use the GitHub releases API only if the page
does not confirm the tag.

If the release is newer and Docker Hub lists the matching tag for both Linux
amd64 and arm64, edit only the tag on the FROM line. Otherwise leave it
unchanged. The next steps handle apt pins, builds, tests and the pull request.

Report the old and new tags with the release URL, or explain why you skipped
the update.
