# Git driving test

Individual, 45 minutes. Work on your own; you may use your notes and `git help`, but not another person.
Everything here is fictional training material.

## Before you start

1. On GitHub, create an **empty** repository under your own account called `git-driving-test` (no README).
2. Clone this repository, then point it at your own copy and push everything:

   ```
   git clone https://github.com/AcademyBank-Cohort2/git-driving-test.git
   cd git-driving-test
   git switch feature/fee-cap
   git switch feature/fee-rounding
   git switch main
   git remote set-url origin https://github.com/<your-username>/git-driving-test.git
   git push -u origin --all
   git push origin --tags
   ```

## Tasks

Do them in order. Use clear commit messages.

1. **Spot the bad commit.** One commit on `main` switched off the daily limit check "temporarily". Undo it **without rewriting history**, then push `main`.
2. **Merge the first feature.** Merge the branch `feature/fee-cap` into `main`.
3. **Merge the second feature.** Merge `feature/fee-rounding` into `main`. It conflicts with the first: keep **both** changes, so the fee is capped **and** rounded. Push `main`.
4. **Ignore what should not be tracked.** The file `debug.log` is tracked by mistake. Stop tracking it, keep it on your disk, and make sure Git ignores `*.log` files from now on. Push.
5. **Make a change through a pull request.** On a new branch called `docs/changelog`, add a line for today in `CHANGELOG.md`, push the branch, and open a pull request into `main` in **your own** repository. Merge it yourself on GitHub.
6. **Release it.** Pull the merged `main`, tag it `v1.1.0` with an annotated tag, push the tag, and publish a GitHub Release from it.

When you finish, put your repository link in the chat. The facilitator marks your repository against a rubric.
